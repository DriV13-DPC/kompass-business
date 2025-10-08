<?php
require('fpdf.php');
require_once('./../config/var_nmclt.php');
require_once('./../config/conx.php');

$con = conx_bdd();

//Initialisation
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true,5);

//Initialisation des valeur de la bdd
	define('EURO',chr(128));
	$q = ($_GET['q']);
	
    $sql="SELECT * FROM factureindependant WHERE id = '".$q."'";
    $result = $con->query($sql);
    $factureIndp = $result->fetch();
    $idClient = $factureIndp['clientID'];

    $result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
    $cli = $result3->fetch();

    $idFactureIndp = $factureIndp['id'];
	$getFacture = $con->query("SELECT * FROM facture WHERE idFactureIndp = '$idFactureIndp'");
	$facture = $getFacture->fetch();
    $idFacture = $facture['id'];

// Entete
include('./../config/entete_pdf.php');

// Info Client

$pdf->SetFont('Arial','B', 13);
$pdf->SetXY(115, 17);
$pdf->SetFillColor(100);
$pdf->Cell(78,8, utf8_decode($cli['nom'] . " " . $cli['prenom']), 0, 2 ,'' , false);

$pdf->SetFont('Arial','', 11);
$startX = $pdf->GetX();
$pdf->MultiCell(75, 5, utf8_decode($cli['adresse']), 0,'L' , false);
$pdf->SetX($startX);
$pdf->Cell(30,5, utf8_decode($cli['cp'] . " " . $cli['ville']), 0,2, '', false);
$pdf->Cell(60,9, utf8_decode($cli['tel']), 0, 2 ,'' , false);
$pdf->Cell(60,4, utf8_decode($cli['email']), 0, 2 ,'' , false);

// Date : 
$pdf->SetXY(175,5);
$pdf->SetFont('Arial','B',10);


//Date de création de la facture:

$pdf->SetX(164);
$pdf->SetFont('Arial','B',10);
$str = utf8_decode("Facture du : ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,5,$str);

$pdf->SetFont('Arial','',10);
$dateRest = date('d/m/Y', strtotime($facture['date']));
$pdf->Cell(10,5, $dateRest, 0, 2 ,'' , false);



// Nom Fiche:

$pdf->SetXY(5,55);
$startY = 2 + $pdf->getY();
$pdf->SetFont('Arial','B',18);
$pdf->SetXY( 5 ,$startY);
$str = utf8_decode("Facture N°:    ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str);

$pdf->SetFont('Arial','',18);
$str = utf8_decode(NFAC.'-' . $idFacture);
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str, 0, 0 ,'' , false);


// Section de travail
	// Entete
	$pdf->SetXY(5,$pdf->GetY()+ 2);
    $totalGlobal = 0;
    $TotalHT = 0;
    $TotalHTApresRemise = 0;
    $TotalTVA = 0; 
    $TotalRemiseTTC = 0;
    $tauxTVAMoyen = 0; // Sera calculé à la fin
    $tauxTVAUtilises = array(); // Pour stocker les différents taux de TVA utilisés
	
    $listID = $factureIndp['listID'];

    // GET LIST : 
    $getReq = $con->query("SELECT idArticle as id, baseHT, remise, quantite, commentaire, prixArbitraire, baseTVA, baseTTC FROM listarticletable WHERE linkID = $listID");
	  $jsonStr = '';

	  $dataList =  new stdClass;
	  $i = 0;
	  while ($row= $getReq->fetch(PDO::FETCH_ASSOC)) {
	    $dataList->{$i} = $row;
	    $i++;
	  }
  	// Fin get list

    $newList = json_encode($dataList);
	$jsonList = json_decode($newList,true);
	$contentHeight = $pdf->GetY() + 5;
	$colTravailWidth = 200;
	if(!empty($jsonList)){
		$pdf->SetXY(5, $contentHeight);

		$pdf->SetFont('Arial','',9);
		$pdf->SetFont('Arial','B',13);
		$pdf->SetFillColor(200);
		$pdf->SetFont('Arial','',10);
		$pdf->Cell(105,10, utf8_decode("Désignation"),0,0,'',true);
		$pdf->Cell(20,10, utf8_decode("Prix HT"),0,0,'C',true);

		$tempX = $pdf->GetX();
		$rowHeight = $pdf->getY();
		$pdf->multicell(15,5, utf8_decode("Remise\n%/") .EURO,0,'C',true);
		$pdf->SetXY($tempX+15,$rowHeight);

		$tempX = $pdf->GetX();
		$rowHeight = $pdf->getY();
		$pdf->multicell(18,5, utf8_decode("Prix HT\nremisé U."),0,'C',true);
		$pdf->SetXY($tempX+18,$rowHeight);
		
		$pdf->Cell(8,10, utf8_decode("Qte."),0,0,'C',true);
		$pdf->Cell(10,10, utf8_decode("TVA"),0,0,'C',true);

		$tempX = $pdf->GetX();
		$rowHeight = $pdf->getY();
		$pdf->multicell(23,5, utf8_decode("Prix TTC\nTotal remisé"),0,'C',true);
		//Partie A via les éléments standards
		$pdf->SetFont('Arial','',11);

		$req = 'SELECT * FROM article where id in (';
		foreach ($jsonList as $key => $value) {
		    $req = $req.' ' . $value['id'] . ',';
		}
		$req = rtrim($req, ",") . ')';
	    $res = $con->query($req);

	    $resList = $res->fetchAll();

	    // Parcourir les articles pour calculer les totaux
	    foreach ($jsonList as $key => $jsonElem){
	  		$j = 0;
			foreach ($resList as $key => $value) {
			    if($resList[$key]['id'] == $jsonElem['id']){
					$j=$key;
				}
			}

			$pdf->SetXY(5,$pdf->GetY()+1);

			// position de la ligne du tableau mise en mémoire
			$rowHeight = $pdf->getY();

			//Affichage de la ligne de désignation + mise en mémoire de la hauteur de la prochaine ligne du tableau
			if(strlen($jsonElem['commentaire']) > 0){
				$pdf->MultiCell(105,5,'- '.utf8_decode($resList[$j]['designation']) . ' ('.utf8_decode($jsonElem['commentaire']) .')',0,'L',false);
			}else{
				$pdf->MultiCell(105,5,'- '.utf8_decode($resList[$j]['designation']),0,'L',false);
			}
			$nextRowHeight = $pdf->getY();

			//positionnement d'éciture au milieu de la hauteur du multicell de désignation
			$pdf->setXY(110,($rowHeight + $nextRowHeight - 5)/2);

			$pdf->SetFont('Arial','',11);
			
			// Déterminer le prix HT de base (standard ou arbitraire)
			$prixHT = 0;
			if($jsonElem['prixArbitraire'] > 0) {
				$prixHT = round(floatval($jsonElem['prixArbitraire']), 6);
				$pdf->Cell(20,5, utf8_decode(number_format($prixHT,2)).' ' . EURO,0,0,'C',false);
			} else {
				$prixHT = round(floatval($jsonElem['baseHT']), 6);
				$pdf->Cell(20,5, utf8_decode(number_format($prixHT,2)).' ' . EURO,0,0,'C',false);
			}

			// Récupérer le taux de TVA
			$tauxTVA = round(floatval($jsonElem['baseTVA']), 6);
            
            // Ajouter ce taux à la liste des taux utilisés s'il n'y est pas déjà
            if (!in_array($tauxTVA, $tauxTVAUtilises)) {
                $tauxTVAUtilises[] = $tauxTVA;
            }
			
			// Initialiser les variables pour les calculs avec 6 décimales
			$remiseVal = round(floatval($jsonElem['remise']), 6);
			$quantite = round(floatval($jsonElem['quantite']), 6);
			$remiseSize = 15;
			$prixHTRemise = $prixHT; // Par défaut, sans remise
			$remiseTTC = 0.000000;

			// Traitement des remises
			if($remiseVal > 0){
				if(strpos($jsonElem['remise'], '%')){
					// Cas remise en pourcentage
					$pdf->Cell($remiseSize,5, utf8_decode($jsonElem['remise']),0,0,'C',false);
					
					// PHTR = PHT × (1 - R/100) - garder 6 décimales
					$prixHTRemise = round($prixHT * (1 - ($remiseVal/100)), 6);
					
					// Calcul de la remise TTC = (PHT - PHTR) × (1 + TVA/100) × Quantité
                    $remiseHT = round(($prixHT - $prixHTRemise) * $quantite, 6);
                    $remiseTTC = round($remiseHT * (1 + ($tauxTVA/100)), 6);
				}
				else {
					// Cas remise en euros (montant fixe)
					$pdf->Cell($remiseSize,5, utf8_decode(number_format($remiseVal,2)).EURO,0,0,'C',false);
					
                    // Pour une remise en euros, calculer le prix HT équivalent remisé
                    $prixTTCUnitaire = round($prixHT * (1 + ($tauxTVA/100)), 6);
                    $remiseHTUnitaire = round($remiseVal / (1 + ($tauxTVA/100)), 6);
                    $prixHTRemise = round($prixHT - $remiseHTUnitaire, 6);
					
					// Remise TTC totale
					$remiseTTC = round($remiseVal * $quantite, 6);
				}
			}
			else{
				$pdf->Cell($remiseSize,5, "-",0,0,'C',false);
				$prixHTRemise = $prixHT;
			}
			
			// Calculs finaux avec 6 décimales
            $prixHTTotal = round($prixHT * $quantite, 6);
            $prixHTRemiseTotal = round($prixHTRemise * $quantite, 6);
            $TVAArticle = round($prixHTRemiseTotal * ($tauxTVA/100), 6);
            $prixTTCTotal = round($prixHTRemiseTotal + $TVAArticle, 6);
			
			// Ajouter aux totaux globaux avec 6 décimales
			$TotalHT = round($TotalHT + $prixHTTotal, 6);
			$TotalHTApresRemise = round($TotalHTApresRemise + $prixHTRemiseTotal, 6);
			$TotalRemiseTTC = round($TotalRemiseTTC + $remiseTTC, 6);
            $TotalTVA = round($TotalTVA + $TVAArticle, 6);

			// Afficher le prix HT remisé unitaire
			if($remiseVal > 0){
				$pdf->Cell(18,5, utf8_decode(number_format($prixHTRemise,2)).' ' . EURO,0,0,'C',false);
			}
			else{
				$pdf->Cell(18,5,'-   ',0,0,'C',false);
			}
			
			// Afficher la quantité
			$pdf->Cell(8,5, utf8_decode($jsonElem['quantite']),0,0,'C',false);
			
			// Afficher le taux de TVA
			$pdf->Cell(10,5, utf8_decode(number_format($tauxTVA,1)). '%',0,0,'R',false);
			
			// Afficher le prix TTC total remisé (arrondi à 2 décimales pour affichage)
			$pdf->SetFont('Arial','',11);
			$pdf->Cell(23,5, number_format($prixTTCTotal,2).' ' . EURO,0,2,'C',false);

			$pdf->setY($nextRowHeight);
	    }
	}
	else {
	    $totalGlobal = 0;
	    $TotalHT = 0;
	    $TotalHTApresRemise = 0;
	    $TotalTVA = 0; 
	    $TotalRemiseTTC = 0;
	    $pdf->SetXY(5, $contentHeight);

		$pdf->SetFont('Arial','',9);
		$pdf->SetFont('Arial','B',13);
		$pdf->SetFillColor(200);
		$pdf->SetFont('Arial','',10);
		$pdf->Cell(105,10, utf8_decode("Désignation"),0,0,'',true);
		$pdf->Cell(20,10, utf8_decode("Prix HT"),0,0,'C',true);

		$tempX = $pdf->GetX();
		$rowHeight = $pdf->getY();
		$pdf->multicell(15,5, utf8_decode("Remise\n%/") .EURO,0,'C',true);
		$pdf->SetXY($tempX+15,$rowHeight);

		$tempX = $pdf->GetX();
		$rowHeight = $pdf->getY();
		$pdf->multicell(18,5, utf8_decode("Prix HT\nremisé U."),0,'C',true);
		$pdf->SetXY($tempX+18,$rowHeight);
		
		$pdf->Cell(8,10, utf8_decode("Qte."),0,0,'C',true);
		$pdf->Cell(10,10, utf8_decode("TVA"),0,0,'C',true);
		$tempX = $pdf->GetX();
		$rowHeight = $pdf->getY();
		$pdf->multicell(23,5, utf8_decode("Prix TTC\nTotal remisé"),0,'C',true);
		//Partie A via les éléments standards
		$pdf->SetFont('Arial','',11);

		$pdf->SetXY(5, $contentHeight+25);
	}

// Calculer le taux de TVA moyen si nécessaire pour l'affichage
if ($TotalHTApresRemise > 0) {
    $tauxTVAMoyen = ($TotalTVA / $TotalHTApresRemise) * 100;
} else {
    $tauxTVAMoyen = 0;
}

// Calculer le total TTC final avec 6 décimales
$totalGlobal = round($TotalHTApresRemise + $TotalTVA, 6);

$heightcol2 = $pdf->GetY();

$heightCommentaire = 190;
if($heightcol2> $heightCommentaire){
	$heightCommentaire = $heightcol2;
}


$pdf->SetXY(5, $heightCommentaire+3);
if($factureIndp['commentaire'] != ''){
	//Section Commentaire
	$pdf->SetXY(5, $pdf->GetY()+5 );
	$pdf->SetFont('Arial','B',13);
	$pdf->SetFillColor(200);
	$pdf->Cell($colTravailWidth, 7, utf8_decode("Commentaire"), 0, 2 ,'C' , true);

	$pdf->SetXY(5, $pdf->GetY() + 1);
	$pdf->SetFont('Arial','',10);
	$pdf->MultiCell($colTravailWidth, 4, utf8_decode($factureIndp['commentaire']), 0, 'L');
	$heightcol1 = $pdf->GetY();
}


$heightcol1 = $pdf->GetY();

$heightCommentaire = 220;
if($heightcol1> $heightCommentaire){
	$heightCommentaire = $heightcol1;
}

$pdf->SetXY(5, $heightCommentaire+3);

$pdf->SetFillColor(200);

if($pdf->getY()+51> 291){
	$pdf->AddPage();
}
$val1 = $pdf->getY();

//Ligne séparation
$pdf->SetLineWidth(0.3);
$pdf->Line(3, $pdf->GetY()+2, 207,  $pdf->GetY()+2);
$pdf->ln();

// Footer :
$footerHeight = $pdf->GetY();

//Liste paiement

$pdf->SetXY(20,$footerHeight+1);
$getReglement = $con->query("SELECT *  FROM reglement r  left outer join moyendepaiement m  on m.id = r.idMoyen  WHERE r.idFact = '$idFacture' ");
$reglement = $getReglement->fetchAll();
if( count($reglement) > 0 ){
	$pdf->SetFont('Arial','',10);
	$str = utf8_decode('Détails des règlements: ');
	foreach ($reglement as $key => $reglementData) {
		if($reglementData['commentaire'] == ''){
			$str = $str . utf8_decode($reglementData['moyen']). ' (' . number_format (round($reglementData['montant'],3),2)  . EURO . ') - ';
		} else {
			$str = $str . utf8_decode($reglementData['moyen']). ' "'.utf8_decode($reglementData['commentaire']).'" (' . number_format (round($reglementData['montant'],3),2)  . EURO . ') - ';
		}
	}

	$pdf->SetX(20);
	$pdf->Multicell(95,5, rtrim($str, '- ' ),1, 'RLBT');
} 

// Facture - Récapitulatif selon la logique demandée
$pdf->SetFont('Arial','',12);
$pdf->SetXY(120,$footerHeight+1);

// Affichage des totaux (arrondi à 2 décimales uniquement pour l'affichage)

// Prix HT initial
$pdf->Cell(60,8, utf8_decode("PRIX HT  "),'LT',0,'R',true);
$pdf->Cell(25,8, number_format($TotalHT,2) . ' ' . EURO,'TR',2,'R',false);

// Prix HT après remise
$pdf->SetX(120);
$pdf->Cell(60,8, utf8_decode("PRIX HT REMISE  "),'L',0,'R',true);
$pdf->Cell(25,8, number_format($TotalHTApresRemise,2) . ' ' . EURO,'R',2,'R',false);

// Remise TTC
if ($TotalRemiseTTC > 0) {
    $pdf->SetX(120);
    $pdf->Cell(60,8, utf8_decode("REMISE TTC  "),'L',0,'R',true);
    $pdf->Cell(25,8, number_format($TotalRemiseTTC,2) . ' ' . EURO,'R',2,'R',false);
}

// TVA
if ($TotalTVA > 0) {
    if (count($tauxTVAUtilises) == 1) {
        $pdf->SetX(120);
        $pdf->Cell(60,8, utf8_decode("TVA (" . number_format($tauxTVAUtilises[0], 1) . "%)  "),'L',0,'R',true);
        $pdf->Cell(25,8, number_format($TotalTVA,2) . ' ' . EURO,'R',2,'R',false);
    } else {
        $pdf->SetX(120);
        $pdf->Cell(60,8, utf8_decode("TVA (mixte)  "),'L',0,'R',true);
        $pdf->Cell(25,8, number_format($TotalTVA,2) . ' ' . EURO,'R',2,'R',false);
    }
} else {
    $pdf->SetX(120);
    $pdf->Cell(60,8, utf8_decode("TVA (0%)  "),'L',0,'R',true);
    $pdf->Cell(25,8, "0.00 " . EURO,'R',2,'R',false);
}

// Prix TTC
$pdf->SetX(120);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(60,8, utf8_decode("PRIX TTC  "),'TLB',0,'R',true);
$pdf->Cell(25,8, number_format($totalGlobal,2) . ' ' . EURO,'RBT',2,'R',false);

// Solde dû
$pdf->SetX(120);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(60,8, utf8_decode("Solde dû  "),'TLB',0,'R',true);
$pdf->Cell(25,8, number_format($facture['solde'],2) . ' ' . EURO,'RTB',2,'R',false);

//Ligne séparation
$pdf->SetDrawColor(200);
$pdf->Line(3, $pdf->GetY()+2, 207,  $pdf->GetY()+2);
$pdf->ln();
$pdf->setX(8);
$pdf->SetFont('Arial','',9);
$pdf->Cell(50,1,utf8_decode('Siret : 89815499200017 - APE : 9511Z'), 0, 0 ,'C', false);
$pdf->SetX($pdf->GetX()+30);
$pdf->Cell(50,1,utf8_decode('IBAN : FR76 1010 7003 9700 1380 5276 115'), 0, 0 ,'C', false);
$pdf->SetX($pdf->GetX()+20);
$pdf->Cell(50,1,utf8_decode('BIC : BRED FRPP XXX'), 0, 0 ,'C', false);

$pdf->Output();
?>
