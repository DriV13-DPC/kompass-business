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

$sql="SELECT * FROM bdsav WHERE num = '".$q."'";
$result = $con->query($sql);
$sav = $result->fetch();
$codmach = $sav['codmach'];
$idClient = $sav['numcli'];
$codvend = $sav['codvend'];

$result2 = $con->query("SELECT * FROM machines WHERE code = '$codmach'");
$mach = $result2->fetch();

$result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
$cli = $result3->fetch();

$result4 = $con->query("SELECT * FROM vendeurs WHERE code = '$codvend'");
$vend = $result4->fetch();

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

// Date de récupération:

$pdf->SetXY(175,5);
$pdf->SetFont('Arial','B',10);
$str = utf8_decode("Entrée: ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,5,$str);

$pdf->SetFont('Arial','B',10);
$dateRd = date('d/m/Y', strtotime($sav['daterecup']));
$pdf->Cell(10,5, $dateRd, 0, 2 ,'' , false);

//Date de Restitution:

// $pdf->SetX(169);
// $pdf->SetFont('Arial','B',10);
// $str = utf8_decode("Resitution: ");
// $sizeOfText = $pdf->GetStringWidth($str);
// $pdf->Cell($sizeOfText,5,$str);

// $pdf->SetFont('Arial','',10);
// $dateRest = date('d/m/Y', strtotime($sav['daterecup']));
// $pdf->Cell(10,5, $dateRest, 0, 2 ,'' , false);

// //Date de rendu:

// $pdf->SetX(175);
// $pdf->SetFont('Arial','B',10);
// $str = utf8_decode("Rendu: ");
// $sizeOfText = $pdf->GetStringWidth($str);
// $pdf->Cell($sizeOfText,5,$str);

// $pdf->SetFont('Arial','',10);
// $dateRendu = date('d/m/Y', strtotime($sav['dateRendu']));
// $pdf->Cell(10,5, $dateRendu, 0, 2 ,'' , false);

// Info Vendeur:

$pdf->SetXY(5,55);
$pdf->SetFont('Arial','B',10);
$str = utf8_decode("Vendeur: ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,4,$str);

$pdf->SetFont('Arial','',10);
$str = utf8_decode($vend['nom'] . " " . $vend['prenom']) ;
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell(10,4, $str, 0, 2 ,'' , false);

// Nom Fiche:
$startY = 2 + $pdf->getY();
$pdf->SetFont('Arial','B',18);
$pdf->SetXY( 5 ,$startY);
$str = utf8_decode("Fiche de prise en charge N°:    ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str);

$pdf->SetFont('Arial','',18);
$str = utf8_decode(NPEC.'-' .$sav['num']);
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str, 0, 2 ,'' , false);

// Info Matériel:
$pdf->SetXY(5,$pdf->GetY()+ 3);
$pdf->SetFont('Arial','',14);
$str = utf8_decode('Matériel: ');
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,4,$str);


$str = utf8_decode($mach['marque'] . " " . $mach['label'] . " " . $mach['couleur']);
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->MultiCell(150,4,$str);


//Section symptome
	$colTravailWidth = 200;
	$pdf->SetXY(5, $pdf->GetY()+5 );
	$pdf->SetFont('Arial','B',13);
	$pdf->SetFillColor(200);
	$pdf->Cell($colTravailWidth, 8, utf8_decode("Symptome"), 0, 2 ,'C' , true);

	$pdf->SetXY(7, $pdf->GetY() + 2);
	$pdf->SetFont('Arial','',11);
	$pdf->MultiCell($colTravailWidth-2, 5, utf8_decode($sav['sympt']), 0, 'L');


// Section de travail
	// Entete

    $listID = $sav['listID'];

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
		$pdf->Cell($colTravailWidth, 8, utf8_decode("Travaux prévus : "), 0, 2 ,'C' , false);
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
				$TotalTVA +=  ((floatval($jsonElem['prixArbitraire']) * (1+(floatval($jsonElem['baseTVA'])/100))) - floatval($jsonElem['prixArbitraire']))*$jsonElem['quantite'] ;
			}
			else {
				$TotalHT += floatval($jsonElem['baseHT'])*$jsonElem['quantite'];
				$TotalTVA +=  (floatval($jsonElem['baseTTC']) - floatval($jsonElem['baseHT']))*$jsonElem['quantite'] ;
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
	
// Positionnement de la partie garantie / footer

$heightCommentaire = 210;
if($heightcol1> $heightCommentaire){
	$heightCommentaire = $heightcol1;
}

//Garantie

if($sav['garanti'] == 'oui'){
	$pdf->SetXY(5,$heightCommentaire+5);
	$pdf->SetFont('Arial','B',13);
	$str = utf8_decode("Réparation sous garantie: ");
	$sizeOfText = $pdf->GetStringWidth($str);
	$pdf->Cell($sizeOfText , 4, $str, 0, 0 ,'L', false);


	$pdf->SetFont('Arial','B',13);
	$str = utf8_decode($sav['garanti']);
	$sizeOfText = $pdf->GetStringWidth($str);
	$pdf->Cell($sizeOfText,4,$str,0,2);

	$pdf->SetXY(5,$pdf->GetY() + 2);
	$pdf->SetFont('Arial','', 11);
	$pdf->MultiCell(200, 4, utf8_decode($sav['cause']),0);

} else {
	$pdf->SetXY(5,$heightCommentaire);
}

if($pdf->getY()+62 > 291){
	// var_dump($pdf->getY()+62);
	$pdf->AddPage();
}
//Ligne séparation
$pdf->SetLineWidth(0.5);
$pdf->Line(3, $pdf->GetY()+2, 207,  $pdf->GetY()+2);
$pdf->ln();

// Accessoires:

$footerHeight = $pdf->GetY();

$pdf->setX(5);
$pdf->SetFont('Arial','B', 12);
$pdf->Cell(5,5,"Accessoires: ", 0, 2);

$startX = 5;
$Y1 = $pdf->GetY()-8;

$pdf->SetXY(7,$pdf->GetY()+3);
$pdf->SetFont('Arial','', 11);
$pdf->Cell(55,5,"Batterie: ");
$pdf->SetFont('Arial','B', 10);
$pdf->Cell(5,3, $sav['bat']);

$pdf->SetXY(7,$pdf->GetY()+5);
$pdf->SetFont('Arial','', 11);
$pdf->Cell(55,5,"Chargeur: ");
$pdf->SetFont('Arial','B', 10);
$pdf->Cell(5,3, $sav['chargeur']);

$pdf->SetXY(7,$pdf->GetY()+5);
$pdf->SetFont('Arial','', 11);
$pdf->SetXY(7, $pdf->GetY()+1);
$pdf->Cell(13,3,"Autre: ");
$pdf->SetFont('Arial','', 10);
$pdf->MultiCell(65,3,utf8_decode($sav['accessoire']),0,'L',false);

$H = $pdf->GetY();
$heightCol2 = $H;
$heightOfRect= $H - $Y1;

$pdf->SetXY($startX, $Y1);
$pdf->SetLineWidth(0.2);
$pdf->RoundedRect($pdf->GetX(), $pdf->GetY()+9, 81, $heightOfRect-5, 3, '1234', 'D');

// Devis

$pdf->SetXY(90,$footerHeight);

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

// Signature

$pdf->SetXY( 130,$footerHeight);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,5,"Signature: ", 0, 2);

$yPositionSignature = $pdf->GetY();
$pdf->RoundedRect($pdf->GetX()-1, $pdf->GetY(), 75, 25, 1, '1234', 'D');


//AFFICHAGE DE LA SIGNATURE
if($sav['sign'] > 0){
	$pdf->Image("../signatures/PEC_".$sav['num'].".png",null,$yPositionSignature+1,73, 23);
}



// Note pour le client

$pdf->SetFont('Arial','B',9);
$pdf->SetXY( 5, $yPositionSignature + 26);
$pdf->Cell(10,4,utf8_decode("Note importante à l'attention du client : "), 0, 2);

$pdf->SetFont('Arial','',9);
$str = utf8_decode('Tout matériel electronique non récupéré,');
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,4,$str, 0, 0);


$pdf->SetFont('Arial','B',9);
$str = utf8_decode(' au delà de 30 jours après notification de réparation sera facturé');
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,4,$str, 0, 0);

$pdf->SetFont('Arial','',9);
$str = utf8_decode(' à 1');
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,4,$str . EURO. utf8_decode(' par jour (jour travaillé) '), 0, 2);

$pdf->setX(5);

$pdf->SetFont('Arial','',9);
$str = utf8_decode('pour frais de garde (sauf cas exceptionnel).');
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,4,$str, 0, 2);

$tempY = $pdf->getY()+2;
$pdf->SetXY(5, $tempY);
$pdf->multicell(200,4,utf8_decode('DEPANN\'PC ne pourra être tenu responsable pour des opérations effectués sur des matériels présentant une défaillance prononcée (hors système) exemple : Perte de données sur stockage defectueux, elements cosmetique défectueux, chaleur anormale constatée...'));

$pdf->SetXY(186, $tempY+4);
$pdf->SetFont('Arial','B',9);
$str = utf8_decode('Des frais à');
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,4,$str,0,0);

$pdf->SetXY(5,$tempY + 8);
$str = utf8_decode('hauteur de 25');
$sizeOfText = $pdf->GetStringWidth($str) + $pdf->GetStringWidth(utf8_decode(' sont appliqués')) +2;
$pdf->Cell($sizeOfText,4,$str . EURO . utf8_decode(' sont appliqués ') , 0, 0);


$pdf->SetFont('Arial','',9);
$str = utf8_decode(' pour le diagnostic en cas de non réparation.');
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,4,$str, 0, 2);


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
   $message = "<p>Cher Client,<br /><br />Nous vous remercions pour votre confiance.<br />Veuillez trouver ci-joint votre fiche de prise en charge. </p>";
   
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
   $mail->AddStringAttachment($doc, 'KBS-'.$sav['num'].' '.$cli['nom'].' '.$cli['prenom'].'.pdf');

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