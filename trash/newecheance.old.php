<?php
require('fpdf.php');
require_once('./../config/conx.php');

$con = conx_bdd();

//Initialisation
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true,5);

//Initialisation des valeur de la bdd
define('EURO',chr(128));
$sql = $_GET['sql'];

$smt= $con->query($sql);
$result = $smt->fetchAll();
// Logo
$pdf->Image("./image/logo2.png", 6 , 4);

// Entete
include('./../config/entete_pdf.php');

$contentHeight = $pdf->GetY() + 5;
$newlist = json_encode($result);
$jsonlist = json_decode($newlist, true);
if (!empty($jsonlist)) {
    $pdf->SetXY(5, $contentHeight);
    $pdf->SetFont('Arial','',8);
    $pdf->SetFont('Arial','B',13);
    $pdf->SetFillColor(200);
    $pdf->SetFont('Arial','',13);
    $pdf->Cell(105,10, utf8_decode("Date"),0,0,'',true);
    $pdf->SetX(40);
    $pdf->Cell(20,10, utf8_decode("Client"),0,0,'',true);
    $pdf->SetX(80);

    $tempX = $pdf->GetX();
    $rowHeight = $pdf->getY();
    $pdf->Cell(40,10, utf8_decode("Téléphone"),0,0,'C',true);
    $pdf->SetXY($tempX+40,$rowHeight);

    $tempX = $pdf->GetX();
    $rowHeight = $pdf->getY();
    $pdf->Cell(40,10, utf8_decode("Montant(ttc/ht)"),0,0,'C',true);
    $pdf->SetXY($tempX+40,$rowHeight);

    $pdf->Cell(40,10, utf8_decode("Solde"),0,0,'C',true);
    $pdf->SetY($pdf->GetY()+6);
    $pdf->SetFont('Arial','',10);
    $pdf->SetX(2);
    $TotalTVA =0;
    $TotalHT = 0;
    $total = 0;
    $tHT = 0;
    $tTVA = 0;
   // (prixArbitraire / (1+ listArticle[tempID].tva/100)).toFixed(3)
    foreach($jsonlist as $key => $jsonelem) {
        $totalGlobal = 0;
        $row;

        if ($jsonelem['idbdsav'] > 0) {
            // echo $jsonelem['idbdsav'] . '\n';
            $sql="SELECT * FROM bdsav WHERE num = '".$jsonelem['num']."'";
            $res = $con->query($sql);
            $sav = $res->fetch();
            $listID = $sav['factureList'];
        } else if ($jsonelem['idFactureIndp'] > 0) {
            $listID = $jsonelem['listID'];
        } else if ($jsonelem['idCommande'] > 0) {
            $getData = $con->query("SELECT * FROM commande WHERE id = " . $jsonelem['idCommande']);
            $commandeData = $getData->fetch();
            $listID = $commandeData['listID'];
        }
    
        // GET LIST : 
        if ($listID > 0) {
        $getReq = $con->query("SELECT idArticle as id, baseHT, remise, quantite, commentaire, prixArbitraire, baseTVA, baseTTC FROM listarticletable WHERE linkID = $listID");
          $jsonStr = '';
    
          $dataList =  new stdClass;
          $i = 0;
          while ($row = $getReq->fetch(PDO::FETCH_ASSOC)) {
            $dataList->{$i} = $row;
            $i++;
          }
          // Fin get list
    
        $newList = json_encode($dataList);
        $jsonList = json_decode($newList,true);
        $contentHeight = $pdf->GetY() + 5;
        if(!empty($jsonList)){
    
            $req = 'SELECT * FROM article where id in (';
            foreach ($jsonList as $key => $value) {
                $req = $req.' ' . $value['id'] . ',';
            }
            $req = rtrim($req, ",") . ')';
            $res = $con->query($req);
    
            $totalGlobal = 0;
            $TotalHT = 0;
            $TotalTVA = 0; 
            $TotalRemise = 0;
    
            $resList = $res->fetchAll();
    
            // while ($donnees = $res->fetch()){
            foreach ($jsonList as $key => $jsonElem){
                  $j = 0;
                foreach ($resList as $key => $value) {
                    if($resList[$key]['id'] == $jsonElem['id']){
                        $j=$key;
                    }
                }
 
                // Affichage des remises et calcules des valeurs remisées
                $prixRemise = floatval($jsonElem['baseHT']);
                $remiseVal = floatval($jsonElem['remise']);
    
                $remiseSize = 15;
                $TVA = 1 + (floatval($jsonElem['baseTVA']))/100;
    
                if($remiseVal > 0){
                    if(strpos($jsonElem['remise'], '%')){
                        if($jsonElem['prixArbitraire'] > 0) { // Cas  % ET Prix Arbitraire
    
                            $prixRemise = floatval($jsonElem['prixArbitraire']) * (1 - ($remiseVal/100));
                            $TotalRemise += floatval($jsonElem['prixArbitraire']) * $TVA *$jsonElem['quantite']*($remiseVal/100);
                        } else { // Cas % UNIQUEMENT
    
                            $prixRemise = floatval($prixRemise) * (1 - ($remiseVal/100));
                            $TotalRemise += floatval($jsonElem['baseTTC'])*$jsonElem['quantite']*($remiseVal/100)*$TVA;
                        }
                    }
                    else {
                        $HT = floatval($jsonElem['baseHT']);
                        $TTC = floatval($jsonElem['baseTTC']);
                        $Q = $jsonElem['quantite'];
    
                        if($jsonElem['prixArbitraire'] > 0) { // Cas  € ET Prix Arbitraire
                            $prixRemise = (floatval($jsonElem['prixArbitraire']) - $remiseVal);
    
                            $HT = $jsonElem['prixArbitraire'];
                            $TTC = $jsonElem['prixArbitraire']*$TVA;
    
                            $TotalRemise += $Q *($TTC-($TVA*($HT-$remiseVal)));
                        }
                        else { // Cas € UNIQUEMENT
                            $prixRemise = (floatval($jsonElem['baseHT']) - $remiseVal);
                            $TotalRemise += $Q *($TTC-($TVA*($HT-$remiseVal)));
                        }
                    }
                }
                $totalLocal = floatval ($prixRemise)*$jsonElem['quantite']*$TVA;
                $totalGlobal += $totalLocal;
    
                if($jsonElem['prixArbitraire'] > 0) {
                    $TotalHT += floatval($jsonElem['prixArbitraire'])*$jsonElem['quantite'];
                    $TotalTVA +=  ((floatval($jsonElem['prixArbitraire']) * (1+(floatval($jsonElem['baseTVA'])/100))) - floatval($jsonElem['prixArbitraire']))*$jsonElem['quantite'] ;
                }
                else {
                    $TotalHT += floatval($jsonElem['baseHT'])*$jsonElem['quantite'];
                    $TotalTVA +=  (floatval($jsonElem['baseTTC']) - floatval($jsonElem['baseHT']))*$jsonElem['quantite'] ;
                }
            }
        }else {
	    $totalGlobal = 0;
	    $TotalHT = 0;
	    $TotalTVA = 0; 
	    $TotalRemise = 0;
        }
    }
    
        $total = $total + $totalGlobal;
        $tHT = $tHT + $TotalHT;
        $tTVA = $tTVA + $TotalTVA;
        $pdf->SetY($pdf->GetY()+7);
        $pdf->Cell(1, 5, ($jsonelem['date']));
        $pdf->SetX(38);
        $pdf->Cell(8, 5, utf8_decode($jsonelem['nom']));
        $pdf->SetY($pdf->GetY()+5);
        $pdf->SetX(38);
        $pdf->Cell(8, 5, (utf8_decode($jsonelem['prenom'])));
        $pdf->SetY($pdf->GetY()-5);
        $pdf->SetX(90);
        $pdf->Cell(8, 5, ($jsonelem['tel']));
        $pdf->SetX(128);
        $pdf->Cell(8, 5, (round($totalGlobal,2) . EURO . '/' . round($TotalHT, 2) . EURO));
        $pdf->SetX(173);
        $pdf->Cell(8, 5, ($jsonelem['solde'] . EURO));
        $pdf->SetY(($pdf->GetY()+7));
        $pdf->SetX(5);
        $pdf->Cell(8, 5, utf8_decode('--------------------------------------------------------------------------------------------------------------------------------------------------------------------'));
    }
    
    $pdf->SetY($pdf->GetY()+15);
    $pdf->SetX(5);
    $pdf->SetFont('Arial','',15);
    $tempht = round($total / (1 + 8.5/100), 2);
    $pdf->Cell(8, 5, ('Total(TTC) :' . round($total,2) . EURO));
    $pdf->SetY($pdf->GetY()+8);
    $pdf->SetX(5);
    $pdf->Cell(8, 5, ('Total(HT) :' . round($tHT,2) . EURO));
    $pdf->SetY($pdf->GetY()+8);
    $pdf->SetX(5);
    $pdf->Cell(8, 5, ('TVA :' . round($tTVA,2) . EURO));
}
$pdf->Output();
?>