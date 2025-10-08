<?php
require('./../fpdf/fpdf.php');
require_once('./../config/var_nmclt.php');
require_once('./../config/conx.php');

$con = conx_bdd();

//DEBUT PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true,5);

//Initialisation des valeur de la bdd
define('EURO',chr(128));
$q = ($_POST['q']);

$sql="SELECT * FROM devisIndependant WHERE id = '".$q."'";
$result = $con->query($sql);
$devis = $result->fetch();
$idClient = $devis['clientID'];

$result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
$cli = $result3->fetch();
    
// Entete

$pdf->SetXY(5, 18);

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

$startY = 2 + $pdf->getY();
// Date d'édition du devis :

$pdf->SetXY(170,5);
$pdf->SetFont('Arial','B',10);
$str = utf8_decode("Devis du: ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,5,$str);

$pdf->SetFont('Arial','B',10);
$dateRd = date('d/m/Y', strtotime($devis['date']));
$pdf->Cell(10,5, $dateRd, 0, 2 ,'' , false);

// Nom Fiche:
$pdf->SetFont('Arial','B',18);
$pdf->SetXY( 5 ,$startY + 5);
$str = utf8_decode("Devis N°:    ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str);

$pdf->SetFont('Arial','',18);
$str = utf8_decode(NDEV.'-'.$devis['id']);
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str, 0, 2 ,'' , false);

$colWidth = 200;

// Section de liste d'articles

$pdf->SetXY(5, $pdf->getY()+5);
	// Entete

    $listID = $devis['listID'];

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
	$contentHeight = $pdf->GetY() ;
    $totalGlobal = 0;
	if(!empty($jsonList)){

		$pdf->SetXY(5, $contentHeight);
		$pdf->SetFont('Arial','B',13);
		$pdf->SetFillColor(200);
		$pdf->Cell($colWidth, 8, utf8_decode("Articles : "), 0, 2 ,'C' , false);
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

			// $j = 0;
			// foreach ($jsonList as $key => $value) {
			//     if($jsonList[$key]['id'] == $donnees['id']){
			// 		$j=$key;
			// 	}
			// }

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
			if($jsonElem['prixArbitraire'] > 0) {
				$pdf->Cell(20,5, utf8_decode(number_format ($jsonElem['prixArbitraire'],2)).' ' . EURO,0,0,'C',false);
			} else {
				$pdf->Cell(20,5, utf8_decode(number_format ($jsonElem['baseHT'],2)).' ' . EURO,0,0,'C',false);
			}

			// Affichage des remises et calcules des valeurs remisées
			$prixRemise = floatval($jsonElem['baseHT']);
			$remiseVal = floatval($jsonElem['remise']);

			$remiseSize = 15;
			$TVA = 1 + (floatval($jsonElem['baseTVA']))/100;

			if($remiseVal > 0){
				if(strpos($jsonElem['remise'], '%')){
					$pdf->Cell($remiseSize,5, utf8_decode($jsonElem['remise']),0,0,'C',false);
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
					$pdf->Cell($remiseSize,5, utf8_decode(number_format ($jsonElem['remise'],2)).EURO,0,0,'C',false);

					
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
			}
			else{
				if($jsonElem['prixArbitraire'] > 0) {
					$pdf->Cell($remiseSize,5, "-",0,0,'C',false);
					$prixRemise = floatval($jsonElem['prixArbitraire']);
				}
				else{
					$pdf->Cell($remiseSize,5, "-",0,0,'C',false);
				}
			}
			$totalLocal = floatval ($prixRemise)*$jsonElem['quantite']*$TVA;
			$totalGlobal += $totalLocal;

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
			}
			else {
				$TotalHT += floatval($jsonElem['baseHT'])*$jsonElem['quantite'];
				$TotalTVA +=  $prixRemise * (floatval($jsonElem['baseTVA'])/100) * $jsonElem['quantite'] ;
			}

			if(floatval($jsonElem['remise'] > 0)){
				$pdf->Cell(18,5, utf8_decode(number_format ($prixRemise,2)).' ' . EURO,0,0,'C',false);
			}
			else{
				$pdf->Cell(18,5,'-   '	,0,0,'C',false);
			}
			$pdf->Cell(8,5, utf8_decode($jsonElem['quantite'] ),0,0,'C',false);
			$pdf->Cell(10,5, utf8_decode($jsonElem['baseTVA']  ). '%',0,0,'R',false);
			$pdf->SetFont('Arial','',11);
			$pdf->Cell(23,5, number_format ($totalLocal,2).' ' . EURO,0,2,'C',false);

			$pdf->setY($nextRowHeight);
	   }
	}
	else {
		$pdf->SetXY(5, $contentHeight+5);
	}
	$heightcol1 = $pdf->GetY();
	
// Positionnement du footer

$heightcol2 = $pdf->GetY();

$heightCommentaire = 190;
if($heightcol2> $heightCommentaire){
	$heightCommentaire = $heightcol2;
}

$pdf->SetXY(5, $heightCommentaire+3);

if ( $devis['commentaire'] != ''){
//Section Commentaire
$pdf->SetXY(5, $pdf->GetY()+5 );
$pdf->SetFont('Arial','B',13);
$pdf->SetFillColor(200);
$pdf->Cell($colWidth, 7, utf8_decode("Commentaire"), 0, 2 ,'C' , true);

$pdf->SetXY(5, $pdf->GetY() + 1);
$pdf->SetFont('Arial','',10);
$pdf->MultiCell($colWidth, 4, utf8_decode($devis['commentaire']), 0, 'L');
$heightcol1 = $pdf->GetY();


}


$heightcol1 = $pdf->GetY();

$heightCommentaire = 220;
if($heightcol1> $heightCommentaire){
	$heightCommentaire = $heightcol1;
}

//Ligne séparation

$pdf->SetXY(5, $heightCommentaire+3);

if($pdf->getY()+45> 291){
	$pdf->AddPage();
}

$pdf->SetLineWidth(0.5);
$pdf->Line(3, $pdf->GetY()+2, 207,  $pdf->GetY()+2);
$pdf->ln();


$footerHeight = $pdf->GetY();// Devis

//Liste paiement

$pdf->SetXY(10,$footerHeight+1);
$getReglement = $con->query("SELECT *  FROM reglement r  left outer join moyendepaiement m  on m.id = r.idMoyen  WHERE r.devisAccompteID = '$q' ");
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

	$pdf->SetX(10);
	$pdf->Multicell(95,5, rtrim($str, '- ' ),1, 'RLBT');
} 

$signatureHeight = $pdf->getY();

// Facture

$pdf->SetFont('Arial','',12);
$pdf->SetXY(120,$footerHeight+1);


$pdf->Cell(60,8, utf8_decode("Total (HT)  "),'LT',0,'R',true);
$pdf->Cell(25,8, number_format (round($TotalHT,3),2) . ' ' . EURO,'TR',2,'R',false);

$pdf->SetFont('Arial','',10);
$pdf->SetX(120);
$pdf->Cell(60,8, utf8_decode("Remise  "),'L',0,'R',true);
$pdf->Cell(25,8, number_format (round($TotalRemise,2, PHP_ROUND_HALF_DOWN),2) . ' ' . EURO,'R',2,'R',false);

$pdf->SetFont('Arial','B',10);
$pdf->SetX(120);
$pdf->Cell(60,8, utf8_decode("TVA  "),'L',0,'R',true);
$pdf->Cell(25,8, number_format (round($TotalTVA,3),2) . ' ' . EURO,'R',2,'R',false);
$pdf->SetX(120);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(60,8, utf8_decode("Total TTC  "),'TLB',0,'R',true);
$pdf->Cell(25,8, number_format (round($totalGlobal,3),2) . ' ' . EURO,'RBT',2,'R',false);

// Solde dû : 
$pdf->SetX(120);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(60,8, utf8_decode("Solde dû  "),'TLB',0,'R',true);
$pdf->Cell(25,8, number_format (round($totalGlobal - floatval($devis['accompte']),3),2) . ' ' . EURO,'RTB',2,'R',false);

// Signature

$pdf->SetXY(10,$signatureHeight+2);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,5,"Signature: ", 0, 2);

$pdf->SetX(30);
$yPositionSignature = $pdf->GetY();
$pdf->RoundedRect($pdf->GetX()-1, $pdf->GetY(), 75, 25, 1, '1234', 'D');

//AFFICHAGE DE LA SIGNATURE
if($devis['sign'] > 0){
	$pdf->Image("../signatures/DEV_".$devis['id'].".png",null,$yPositionSignature +1,73, 23);
}


// Note pour le client

$pdf->SetXY( 5, $yPositionSignature+ 29);

$pdf->SetFont('Arial','',10);

$pdf->multicell(200,4,utf8_decode('Devis gratuit, valable 30 jours et selon disponibilités en stock.'));
$pdf->setX(5);
$pdf->multicell(200,4,utf8_decode('Les prix TTC sont établis sur la base des taux de TVA en vigueur à la date de remise de l\'offre.'));
$pdf->setX(5);
$pdf->multicell(200,4,utf8_decode('Toute variation de ces taux sera répercutée sur les prix.'));


//FIN PDF
$doc = $pdf->Output('S');


// DEBUT MAIL

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require('./src/PHPMailer.php');
require('./src/Exception.php');
require('./src/OAuth.php');
require('./src/SMTP.php');
require('./src/POP3.php');

$mail = new PHPMailer(TRUE);

try {
   
   $commentaire = $_POST['commentaire'];
   $message = "<p>Cher Client,<br /><br />Nous vous remercions pour votre confiance.<br />Veuillez trouver ci-joint votre devis. </p>";

   $mail->setFrom('compta@depannpc.com', 'COMPTA DEPANNPC');
   $mail->addAddress($cli['email'], $cli['nom'] .' '.$cli['prenom']);

   // Ajouter les emails CC si ils existent
   if (!empty($cli['email_cc'])) {
       $emails_cc = explode(',', $cli['email_cc']);
       foreach ($emails_cc as $email_cc) {
           $email_cc = trim($email_cc);
           if (!empty($email_cc) && filter_var($email_cc, FILTER_VALIDATE_EMAIL)) {
               $mail->addCC($email_cc);
           }
       }
   }

   $mail->Subject = 'KBS-'.$sav['num'].' '.$cli['nom'].' '.$cli['prenom'];
   
    if($commentaire != ''){
 	  $message = $message . $commentaire .'<br />';
   }

   $mail->AddEmbeddedImage('icon1.jpg','icon1', 'icon1.jpg');
   $mail->AddEmbeddedImage('icon2.jpg','icon2', 'icon2.jpg');

   $footerMessage = '<br />Cordialement,<br /><br /><img src="cid:icon1" alt="Logo"/><br /><br /><b style="color: red;">Service Comptabilité</b><br/>27C rue Leopold Rambaud<br />97490 Sainte-Clotilde<br />Fixe : 0262 40 13 37<br /><a href="mailto:hadjee15@wanadoo.fr" target="_blank" rel="noopener noreferrer" data-auth="NotApplicable"> compta@depannpc.com</a><br /><br /><img src="cid:icon2" alt="Logo"/>';

   $mail->Body = $message . $footerMessage;
   /* SMTP parameters. */
   $mail->isSMTP(); 
   $mail->Host = 'smtp.office365.com';
   $mail->SMTPAuth = TRUE;
   $mail->IsHTML(TRUE);
   $mail->CharSet = "utf-8";
   $mail->SMTPSecure = 'tls';
   $mail->Username = 'compta@depannpc.com';
   $mail->Password = 'Hijra@632';
   $mail->Port = "587";

   
   //Ajouter pdf en fichier joint
   $mail->AddStringAttachment($doc, 'KBS-'.$devis['id'].' '.$cli['nom'].' '.$cli['prenom'].'.pdf');

   /* Finally send the mail. */

   if($mail->send()) {
	}
}
catch (Exception $e)
{
   echo $e->errorMessage();
}
catch (\Exception $e)
{
   echo $e->getMessage();
}
?>