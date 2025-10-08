<?php
require('./../fpdf/fpdf.php');
require_once('./../config/var_nmclt.php');
require_once('./../config/conx.php');

$con = conx_bdd();

//Initialisation
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true,5);

//Initialisation des valeur de la bdd
define('EURO',chr(128));
$q = ($_POST['q']);

$sql="SELECT * FROM commande WHERE id = '".$q."'";
$result = $con->query($sql);
$commande = $result->fetch();
$idClient = $commande['clientID'];

$result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
$cli = $result3->fetch();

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

$startY = 2 + $pdf->getY();
// Date de création du bon de commande

$pdf->SetXY(169,3);
$pdf->SetFont('Arial','',10);
$str = utf8_decode("Créer le : ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,5,$str);

$pdf->SetFont('Arial','B',10);
$dateRd = date('d/m/Y', strtotime($commande['dateCreation']));
$pdf->Cell(10,5, $dateRd, 0, 2 ,'' , false);

$pdf->SetX(161);
$pdf->SetFont('Arial','',10);
$str = utf8_decode("Commandé le: ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,5,$str);

$pdf->SetFont('Arial','B',10);
$dateRd = date('d/m/Y', strtotime($commande['dateCommande']));
$pdf->Cell(10,5, $dateRd, 0, 2 ,'' , false);

if(!is_null($commande['dateArrive'])){

	$pdf->SetX(170);
	$pdf->SetFont('Arial','',10);
	$str = utf8_decode("Arrivé le: ");
	$sizeOfText = $pdf->GetStringWidth($str);
	$pdf->Cell($sizeOfText,5,$str);

	$pdf->SetFont('Arial','B',10);
	$dateRd = date('d/m/Y', strtotime($commande['dateArrive']));
	$pdf->Cell(10,5, $dateRd, 0, 2 ,'' , false);

}

// Nom Fiche:
$pdf->SetFont('Arial','B',18);
$pdf->SetXY( 5 ,$startY + 5);
$str = utf8_decode("Bon de commande N°:    ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str);

$pdf->SetFont('Arial','',18);
$str = utf8_decode(NBDC.'-'.$commande['id']);
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str, 0, 2 ,'' , false);

$colWidth = 200;

// Section de liste d'articles

$pdf->SetXY(5, $pdf->getY()+5);
	// Entete

    $listID = $commande['listID'];

    // GET LIST : 
	   $getReq = $con->query("SELECT idArticle as id, baseHT, remise, quantite, commentaire, prixArbitraire, baseTVA, baseTTC, baseAchat FROM listarticletable WHERE linkID = $listID");
	  $jsonStr = '';

	  $dataList =  new stdClass;
	  $i = 0;
	  while ($row= $getReq->fetch(PDO::FETCH_ASSOC)) {
	    if($row['baseHT'] == 0 && $row['baseAchat'] == 0){ // Ce test vérifie si l'article est incomplet dû au prix d'achat et de vente nulles.
	      $row['complet'] = 0;
	    }
	    else {
	      $row['complet'] = 1;
	    }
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
	    while ($donnees = $res->fetch()){
	  		$j = 0;
			foreach ($jsonList as $key => $value) {
			    if($jsonList[$key]['id'] == $donnees['id']){
					$j=$key;
				}
			}

			$pdf->SetXY(5,$pdf->GetY()+1);

			// position de la ligne du tableau mise en mémoire
			$rowHeight = $pdf->getY();

			//Affichage de la ligne de désignation + mise en mémoire de la hauteur de la prochaine ligne du tableau
			if(strlen($jsonList[$j]['commentaire']) > 0){
				$pdf->MultiCell(105,5,'- '.utf8_decode($donnees['designation']) . ' ('.utf8_decode($jsonList[$j]['commentaire']) .')',0,'L',false);
			}else{
				$pdf->MultiCell(105,5,'- '.utf8_decode($donnees['designation']),0,'L',false);
			}
			$nextRowHeight = $pdf->getY();

			//positionnement d'éciture au milieu de la hauteur du multicell de désignation
			$pdf->setXY(110,($rowHeight + $nextRowHeight - 5)/2);

			if($donnees['complet'] == 1){ // CAS article Complet ------------------------------------------------------------------------------------
				$pdf->SetFont('Arial','',11);
				if($jsonList[$j]['prixArbitraire'] > 0) {
					$pdf->Cell(20,5, utf8_decode(number_format ($jsonList[$j]['prixArbitraire'],2)).' ' . EURO,0,0,'C',false);
				} else {
					$pdf->Cell(20,5, utf8_decode(number_format ($jsonList[$j]['baseHT'],2)).' ' . EURO,0,0,'C',false);
				}

				// Affichage des remises et calcules des valeurs remisées
				$prixRemise = floatval($jsonList[$j]['baseHT']);
				$remiseVal = floatval($jsonList[$j]['remise']);

				$remiseSize = 15;
				$TVA = 1 + (floatval($jsonList[$j]['baseTVA']))/100;

				if($remiseVal > 0){
					if(strpos($jsonList[$j]['remise'], '%')){
						$pdf->Cell($remiseSize,5, utf8_decode($jsonList[$j]['remise']),0,0,'C',false);
						if($jsonList[$j]['prixArbitraire'] > 0) { // Cas  % ET Prix Arbitraire

							$prixRemise = floatval($jsonList[$j]['prixArbitraire']) * (1 - ($remiseVal/100));
							$TotalRemise += floatval($jsonList[$j]['prixArbitraire']) * $TVA *$jsonList[$j]['quantite']*($remiseVal/100);
						} else { // Cas % UNIQUEMENT

							$prixRemise = floatval($prixRemise) * (1 - ($remiseVal/100));
							$TotalRemise += floatval($jsonList[$j]['baseTTC'])*$jsonList[$j]['quantite']*($remiseVal/100)*$TVA;
						}
					}
					else {
						$pdf->Cell($remiseSize,5, utf8_decode(number_format ($jsonList[$j]['remise'],2)).EURO,0,0,'C',false);

						
						$HT = floatval($jsonList[$j]['baseHT']);
						$TTC = floatval($jsonList[$j]['baseTTC']);
						$Q = $jsonList[$j]['quantite'];

						if($jsonList[$j]['prixArbitraire'] > 0) { // Cas  € ET Prix Arbitraire
							$prixRemise = (floatval($jsonList[$j]['prixArbitraire']) - $remiseVal);

							$HT = $jsonList[$j]['prixArbitraire'];
							$TTC = $jsonList[$j]['prixArbitraire']*$TVA;

							$TotalRemise += $Q *($TTC-($TVA*($HT-$remiseVal)));
						}
						else { // Cas € UNIQUEMENT
							$prixRemise = (floatval($jsonList[$j]['baseHT']) - $remiseVal);
							$TotalRemise += $Q *($TTC-($TVA*($HT-$remiseVal)));
						}
					}
				}
				else{
					if($jsonList[$j]['prixArbitraire'] > 0) {
						$pdf->Cell($remiseSize,5, "-",0,0,'C',false);
						$prixRemise = floatval($jsonList[$j]['prixArbitraire']);
					}
					else{
						$pdf->Cell($remiseSize,5, "-",0,0,'C',false);
					}
				}
				$totalLocal = floatval ($prixRemise)*$jsonList[$j]['quantite']*$TVA;
				$totalGlobal += $totalLocal;

				if($jsonList[$j]['prixArbitraire'] > 0) {
					$TotalHT += floatval($jsonList[$j]['prixArbitraire'])*$jsonList[$j]['quantite'];
					$TotalTVA +=  ((floatval($jsonList[$j]['prixArbitraire']) * (1+(floatval($jsonList[$j]['baseTVA'])/100))) - floatval($jsonList[$j]['prixArbitraire']))*$jsonList[$j]['quantite'] ;
				}
				else {
					$TotalHT += floatval($jsonList[$j]['baseHT'])*$jsonList[$j]['quantite'];
					$TotalTVA +=  (floatval($jsonList[$j]['baseTTC']) - floatval($jsonList[$j]['baseHT']))*$jsonList[$j]['quantite'] ;
				}

				if(floatval($jsonList[$j]['remise'] > 0)){
					$pdf->Cell(18,5, utf8_decode(number_format ($prixRemise,2)).' ' . EURO,0,0,'C',false);
				}
				else{
					$pdf->Cell(18,5,'-   '	,0,0,'C',false);
				}
				$pdf->Cell(8,5, utf8_decode($jsonList[$j]['quantite'] ),0,0,'C',false);
				$pdf->Cell(10,5, utf8_decode($jsonList[$j]['baseTVA']  ). '%',0,0,'R',false);
				$pdf->SetFont('Arial','',11);
				$pdf->Cell(23,5, number_format ($totalLocal,2).' ' . EURO,0,2,'C',false);

				$pdf->setY($nextRowHeight);
			} else {
				// CAS INCOMPLET
				$pdf->Cell(20,5, '-',0,0,'C',false);
				$pdf->Cell($remiseSize,5, '-',0,0,'C',false);
				$pdf->Cell(18,5,'-   '	,0,0,'C',false);
				$pdf->Cell(8,5, '-',0,0,'C',false);
				$pdf->Cell(10,5, '-',0,0,'C',false);
				$pdf->Cell(23,5, '-',0,2,'C',false);
			}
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

if ( $commande['commentaire'] != ''){
//Section Commentaire
$pdf->SetXY(5, $pdf->GetY()+5 );
$pdf->SetFont('Arial','B',13);
$pdf->SetFillColor(200);
$pdf->Cell($colWidth, 7, utf8_decode("Commentaire"), 0, 2 ,'C' , true);

$pdf->SetXY(5, $pdf->GetY() + 1);
$pdf->SetFont('Arial','',10);
$pdf->MultiCell($colWidth, 4, utf8_decode($commande['commentaire']), 0, 'L');
$heightcol1 = $pdf->GetY();


}


$heightcol1 = $pdf->GetY();

$heightCommentaire = 240;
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


$footerHeight = $pdf->GetY();
// Devis

$pdf->SetXY(50,$footerHeight);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,5,"Devis: ", 0, 2);

$pdf->SetFont('Arial','',12);
$pdf->RoundedRect($pdf->GetX()-1, $pdf->GetY(), 35, 8, 1, '1234', 'D');
$str= '';
$sizeOfText = $pdf->GetStringWidth($totalGlobal);
if($sizeOfText>1){
	$str=number_format (round($totalGlobal,3),2) . ' ' . EURO;
}	
$pdf->Cell(22,8, $str,0,0,'C');

// Accompte
$pdf->SetXY(90,$footerHeight);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,5,"Accompte: ", 0, 2);

$pdf->SetFont('Arial','',12);
$pdf->RoundedRect($pdf->GetX()-1, $pdf->GetY(), 35, 8, 1, '1234', 'D');
$str= '';
$sizeOfText = $pdf->GetStringWidth($commande['accompte']);
if($sizeOfText>1){
	$str=number_format (round($commande['accompte'],3),2) . ' ' . EURO;
}	
$pdf->Cell(22,8, $str,0,0,'C');


// Signature

$pdf->SetXY( 130,$footerHeight);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,5,"Signature: ", 0, 2);

$yPositionSignature = $pdf->GetY();
$pdf->RoundedRect($pdf->GetX()-1, $pdf->GetY(), 75, 25, 1, '1234', 'D');

//AFFICHAGE DE LA SIGNATURE
if($commande['sign'] > 0){
	$pdf->Image("../signatures/COM_".$commande['id'].".png",null,$yPositionSignature +1,73, 23);
}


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
   $mail->AddStringAttachment($doc, 'KBS-'.$commande['id'].' '.$cli['nom'].' '.$cli['prenom'].'.pdf');

   /* Finally send the mail. */
   $mail->send();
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