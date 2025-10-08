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

$sql="SELECT * FROM facture WHERE id = '".$q."'";
$result = $con->query($sql);
$factureCmd = $result->fetch();
$getData = $con->query("SELECT * FROM commande WHERE id = " . $factureCmd['idCommande']);
$commandeData = $getData->fetch();

$idClient = $commandeData['clientID'];

$result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
$cli = $result3->fetch();

$idfactureCmd = $factureCmd['id'];
$facture = $factureCmd;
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
$str = utf8_decode("Facture  N°:    ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str);

$pdf->SetFont('Arial','',18);
$str = utf8_decode(NFAC.'-' . $idFacture);
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str, 0, 0 ,'' , false);

$pdf->SetFont('Arial','B',12);
$str = utf8_decode('Réf. commande: ' . $commandeData['id']);
$sizeOfText = $pdf->GetStringWidth($str);

$pdf->SetX(144);
$pdf->Cell($sizeOfText+20,2,$str, 0, 2 ,'R' , false);

// Section de travail
	// Entete
	$pdf->SetXY(5,$pdf->GetY()+ 2);
    $totalGlobal = 0;


    $listID = $commandeData['listID'];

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
	    }
	}
	else {
	    $totalGlobal = 0;
	    $TotalHT = 0;
	    $TotalTVA = 0; 
	    $TotalRemise = 0;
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


$heightcol2 = $pdf->GetY();

$heightCommentaire = 190;
if($heightcol2> $heightCommentaire){
	$heightCommentaire = $heightcol2;
}


$pdf->SetXY(5, $heightCommentaire+3);
if($commandeData['commentaire'] != ''){
	//Section Commentaire
	$pdf->SetXY(5, $pdf->GetY()+5 );
	$pdf->SetFont('Arial','B',13);
	$pdf->SetFillColor(200);
	$pdf->Cell($colTravailWidth, 7, utf8_decode("Commentaire"), 0, 2 ,'C' , true);

	$pdf->SetXY(5, $pdf->GetY() + 1);
	$pdf->SetFont('Arial','',10);
	$pdf->MultiCell($colTravailWidth, 4, utf8_decode($commandeData['commentaire']), 0, 'L');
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
$pdf->Cell(25,8, number_format (round($facture['solde'],3),2) . ' ' . EURO,'RTB',2,'R',false);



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
   $message = "<p>Cher Client,<br /><br />Nous vous remercions pour votre confiance.<br />Veuillez trouver ci-joint votre facture. </p>";

   $mail->setFrom('compta@depannpc.com', 'COMPTA DEPANNPC');
   $mail->addAddress($cli['email'], $cli['nom'] .' '.$cli['prenom']);
   //$mail->Subject = 'Facture DepannPC';
   $mail->Subject = 'KBS-'.$idFacture.' '.$cli['nom'].' '.$cli['prenom'];
    if($commentaire != ''){
 	  $message = $message . $commentaire .'<br />';
   }
   
   $mail->AddEmbeddedImage('icon1.jpg','icon1', 'icon1.jpg');
   $mail->AddEmbeddedImage('icon2.jpg','icon2', 'icon2.jpg');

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

   $footerMessage = '<p>Votre satisfaction est notre priorité.<br />Merci de laisser une évaluation de nos services sur notre espace Google. Si vous avez été satisfait de nos services, n’hésitez pas à actionner les 5 étoiles en cliquant sur le lien suivant :</p><a style="padding: 8px 12px; background-color: #FF4C4C; color: #FFFFFF; " href="https://www.google.com/search?hl=fr-FR&gl=fr&q=DEPANNPC,+27+Rue+L%C3%A9opold+Rambaud,+Sainte-Clotilde+97490,+La+R%C3%A9union&ludocid=10824131342714317841&lsig=AB86z5XZfF0HrWJKye3m4ZvqfH9h#lrd=0x21827f7a060db921:0x96370a1b84a8ac11,3" >Cliquez ici</a><br /><br />Cordialement,<br /><br /><img src="cid:icon1" alt="Logo"/><br /><br /><b style="color: red;">Service Comptabilité</b><br/>27C rue Leopold Rambaud<br />97490 Sainte-Clotilde<br />Fixe : 0262 40 13 37<br /><a href="mailto:hadjee15@wanadoo.fr" target="_blank" rel="noopener noreferrer" data-auth="NotApplicable"> compta@depannpc.com</a><br /><br /><img src="cid:icon2" alt="Logo"/>';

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
   $mail->AddStringAttachment($doc, 'KBS-'.$idFacture.' '.$cli['nom'].' '.$cli['prenom'].'.pdf');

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