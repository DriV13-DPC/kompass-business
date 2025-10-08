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
    /* Modif : ajout colonne N° Facture*/
    $pdf->Cell(105,10, utf8_decode("N° Facture"),0,0,'',true);
    $pdf->SetX(40);
    /* Fin modif*/
    $pdf->Cell(105,10, utf8_decode("Date"),0,0,'',true);
    $pdf->SetX(60);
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
    // $tHT = 0;
    $tHTremise = 0;
    // $tTotalRemise = 0;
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
            $totalHTremise = 0;
    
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
                            $TotalRemise += floatval($jsonElem['prixArbitraire']) * $jsonElem['quantite'] * ($remiseVal/100);
                            // Calcule remise total sur HT uniquement, donc sans calcule TVA
                        } else { // Cas % UNIQUEMENT
    
                            $prixRemise = floatval($prixRemise) * (1 - ($remiseVal/100));
                            $TotalRemise += floatval($jsonElem['baseHT']) * $jsonElem['quantite'] * ($remiseVal/100);
                            // Calcule remise total sur HT uniquement, donc sans calcule TVA
                        }
                    }
                    else {
                        $HT = floatval($jsonElem['baseHT']);
                        $TTC = floatval($jsonElem['baseTTC']);
                        $Q = $jsonElem['quantite'];
                        $remiseValHT = $remiseVal / ($TVA * 100) * 100;
                        // La remise € est renseigné en TTC dans UI, il faut donc la passer en HT pour le calcule de remise
    
                        if($jsonElem['prixArbitraire'] > 0) { // Cas  € ET Prix Arbitraire
                            $HT = $jsonElem['prixArbitraire'];
                            $TTC = $jsonElem['prixArbitraire']*$TVA;
    
                            $prixRemise = (floatval($jsonElem['prixArbitraire']) - $remiseValHT);
                            $TotalRemise += $Q *($TTC-($TVA*($HT-$remiseValHT)));
                        }
                        else { // Cas € UNIQUEMENT
                            $prixRemise = (floatval($jsonElem['baseHT']) - $remiseValHT);
                            $TotalRemise += $Q *($TTC-($TVA*($HT-$remiseValHT)));
                        }
                    }
                } else {
                    if($jsonElem['prixArbitraire'] > 0) {
                        $prixRemise = floatval($jsonElem['prixArbitraire']);
                    }
                }
    
                if($jsonElem['prixArbitraire'] > 0) {
                    $TotalHT += floatval($jsonElem['prixArbitraire'])*$jsonElem['quantite'];

                    if($remiseVal > 0){
                        if(strpos($jsonElem['remise'], '%')){ // Prix arbitraire + %
                            $TotalTVA += floatval($jsonElem['prixArbitraire']) * $jsonElem['quantite'] * ($remiseVal/100) * (floatval($jsonElem['baseTVA'])/100);
                        } else { // Prix arbitraire + €
                            $TotalTVA += (floatval($jsonElem['prixArbitraire']) - $remiseValHT) * $jsonElem['quantite'] * (floatval($jsonElem['baseTVA'])/100);
                        }
                    } else { // Prix arbitraire uniquement
                        $TotalTVA += floatval($jsonElem['prixArbitraire']) * $jsonElem['quantite'] * (floatval($jsonElem['baseTVA'])/100);
                    }
                } else {
                    $TotalHT += floatval($jsonElem['baseHT'])*$jsonElem['quantite'];
                    $TotalTVA +=  $prixRemise * (floatval($jsonElem['baseTVA'])/100) * $jsonElem['quantite'] ;
                }

                $totalHTremise += floatval($prixRemise) * $jsonElem['quantite'];
                $totalLocal = floatval($prixRemise) * $jsonElem['quantite'] * $TVA;
                $totalGlobal += $totalLocal;
            }
        } else {
            $totalHTremise = 0;
    	    $totalGlobal = 0;
    	    $TotalHT = 0;
    	    $TotalTVA = 0; 
    	    $TotalRemise = 0;
        }
    }
    
        $total += $totalGlobal;             // Cumule des factures TTC
        // $tHT += $TotalHT;                   // Cumule des facture HT avant remise
        $tHTremise += $totalHTremise;       // Cumule des facture HT après remise
        // $tTotalRemise += $TotalRemise;      // Cumule des remises
        $tTVA += $TotalTVA;                 // Cumule des TVA
        $pdf->SetY($pdf->GetY()+7);
        $pdf->Cell(1, 5, ("KBS - ".$jsonelem['id']));
        $pdf->SetX(38);
        $pdf->Cell(1, 5, ($jsonelem['date']));
        $pdf->SetX(62);
        $pdf->Cell(1, 5, utf8_decode($jsonelem['nom']));
        $pdf->SetY($pdf->GetY()+5);
        $pdf->SetX(62);
        $pdf->Cell(1, 5, utf8_decode($jsonelem['prenom']));
        $pdf->SetY($pdf->GetY()-5);
        $pdf->SetX(90);
        $pdf->Cell(8, 5, ($jsonelem['tel']));
        $pdf->SetX(128);
        $pdf->Cell(8, 5, (round($totalGlobal,2) . EURO . '/' . round($totalHTremise, 2) . EURO));
        $pdf->SetX(173);
        $pdf->Cell(8, 5, ($jsonelem['solde'] . EURO));
        $pdf->SetY(($pdf->GetY()+7));
        $pdf->SetX(5);
        $pdf->Cell(8, 5, utf8_decode('--------------------------------------------------------------------------------------------------------------------------------------------------------------------'));
    }
    
    $pdf->SetY($pdf->GetY()+15);
    $pdf->SetX(5);
    $pdf->SetFont('Arial','',15);
    // $total = $tHT + $tTVA;
    // $tempht = round($total / (1 + 8.5/100), 2);
    $pdf->Cell(8, 5, (utf8_decode('Total(TTC) :') . round($total,2) . EURO));
    $pdf->SetY($pdf->GetY()+8);
    $pdf->SetX(5);
    $pdf->Cell(8, 5, (utf8_decode('Total(HT après remise) :') . round(($tHTremise),2) . EURO));
    $pdf->SetY($pdf->GetY()+8);
    $pdf->SetX(5);
    $pdf->Cell(8, 5, (utf8_decode('TVA :') . round($tTVA,2) . EURO));
}
$pdf->Output();
?>