<?php
$active_site = "kompass-business";

switch ($active_site) {
	case 'saint-denis':
	// ############################# Saint-Denis ######################################
	$pdf->Image("./../img/logo_pdf.png", 6 , 4);
	$pdf->SetFont('Arial','B',14);
	$pdf->SetXY(5, 17);
	$pdf->Cell(30,7, 'DEPANNPC', 0, 2 ,'' , false);
	$pdf->SetFont('Arial','B',9);
	$pdf->Cell(30,3, '27C RUE LEOPOLD RAMBAUD', 0, 2 ,'' , false);
	$pdf->Cell(30,3, 'LOCAL C', 0, 2 ,'' , false);
	$pdf->Cell(30,4, '97400 SAINTE-CLOTILDE', 0, 2 ,'' , false);
	$pdf->SetFont('Arial','',11);
	$pdf->Cell(30,4, utf8_decode('Tél: 0262401337'), 0, 2 ,'' , false);
	$pdf->Cell(30,4, 'Site web: www.depannpc.com', 0, 2 ,'' , false);
	$pdf->Cell(30,4, 'Email: hadjee15@wanadoo.fr', 0, 2 ,'' , false);
	##### MESSAGE SATISFACTION MAIL CLIENT #####
	$footerMessage = '<p>Votre satisfaction est notre priorité.<br />Merci de laisser une évaluation de nos services sur notre espace Google. Si vous avez été satisfait de nos services, n’hésitez pas à actionner les 5 étoiles en cliquant sur le lien suivant :</p><a style="padding: 8px 12px; background-color: #FF4C4C; color: #FFFFFF; " href="https://www.google.com/search?hl=fr-FR&gl=fr&q=DEPANNPC,+27+Rue+L%C3%A9opold+Rambaud,+Sainte-Clotilde+97490,+La+R%C3%A9union&ludocid=10824131342714317841&lsig=AB86z5XZfF0HrWJKye3m4ZvqfH9h#lrd=0x21827f7a060db921:0x96370a1b84a8ac11,3" >Cliquez ici</a><br /><br />Cordialement,<br /><br /><img src="cid:icon1" alt="Logo"/><br /><br /><b style="color: red;">Service Comptabilité</b><br/>27C rue Leopold Rambaud<br />97490 Sainte-Clotilde<br />Fixe : 0262 40 13 37<br /><a href="mailto:hadjee15@wanadoo.fr" target="_blank" rel="noopener noreferrer" data-auth="NotApplicable"> compta@depannpc.com</a><br /><br /><img src="cid:icon2" alt="Logo"/>';
	break;

	case 'saint-pierre':
	// ############################# Saint-Pierre ######################################
	$pdf->Image("./../img/logo_pdf.png", 6 , 4);
	$pdf->SetFont('Arial','B',14);
	$pdf->SetXY(5, 17);
	$pdf->Cell(30,7, 'DEPANNPC', 0, 2 ,'' , false);
	$pdf->SetFont('Arial','B',9);
	$pdf->Cell(30,3, '108 RUE MARIUS ET ARY LEBLOND', 0, 2 ,'' , false);
	$pdf->Cell(30,4, '97410 SAINTE-PIERRE', 0, 2 ,'' , false);
	$pdf->SetFont('Arial','',11);
	$pdf->Cell(30,4, utf8_decode('Tél: 0262401337'), 0, 2 ,'' , false);
	$pdf->Cell(30,4, 'Site web: www.depannpc.com', 0, 2 ,'' , false);
	$pdf->Cell(30,4, 'Email: hadjee15@wanadoo.fr', 0, 2 ,'' , false);
	// ##### MESSAGE SATISFACTION MAIL CLIENT #####
	$footerMessage = '<p>Votre satisfaction est notre priorité.<br />Merci de laisser une évaluation de nos services sur notre espace Google. Si vous avez été satisfait de nos services, n’hésitez pas à actionner les 5 étoiles en cliquant sur le lien suivant :</p><a style="padding: 8px 12px; background-color: #FF4C4C; color: #FFFFFF; " href="https://g.page/r/CSYy9OjwiyuUEAI/review" >Cliquez ici</a><br /><br />Cordialement,<br /><br /><img src="cid:icon1" alt="Logo"/><br /><br /><b style="color: red;">Service Comptabilité</b><br/>27C rue Leopold Rambaud<br />97490 Sainte-Clotilde<br />Fixe : 0262 40 13 37<br /><a href="mailto:hadjee15@wanadoo.fr" target="_blank" rel="noopener noreferrer" data-auth="NotApplicable"> compta@depannpc.com</a><br /><br /><img src="cid:icon2" alt="Logo"/>';
	break;

	case 'kompass-business':
	// ############################# Kompass-Business ######################################
	$pdf->Image("./../img/logo_kbs.jpg", 6 , 4);
	// DEPANN PC BUSINESS :
	$pdf->SetTextColor(220,50,50); // Setcolor juste pour que DEPANNPC BUSINESS SERVICE soit en rouge
	$pdf->SetFont('Arial','B',10); // Modif taille de la police
	$pdf->SetXY(5, 17);
	$pdf->Cell(30,7, 'DEPANNPC BUSINESS SERVICE', 0, 2 ,'' , false);
	$pdf->SetTextColor(0,0,0); // On refait un setcolor pour que le reste soit en noir
	// ADRESSE :
	$pdf->SetFont('Arial','B',9);
	$pdf->Cell(30,3, '27 RUE LEOPOLD RAMBAUD', 0, 2 ,'' , false);
	$pdf->Cell(30,4, '97400 SAINTE-CLOTILDE', 0, 2 ,'' , false);
	// TEL + URL :
	$pdf->SetFont('Arial','',11);
	$pdf->Cell(30,4, utf8_decode('0262 40 13 37'), 0, 2 ,'' , false);
	$pdf->Cell(30,4, 'www.depannpc.com', 0, 2 ,'' , false);
	// $pdf->Cell(30,4, 'Email: hadjee15@wanadoo.fr', 0, 2 ,'' , false);
	// ##### MESSAGE SATISFACTION MAIL CLIENT #####
	$footerMessage = '<p>Votre satisfaction est notre priorité.<br />Merci de laisser une évaluation de nos services sur notre espace Google. Si vous avez été satisfait de nos services, n’hésitez pas à actionner les 5 étoiles en cliquant sur le lien suivant :</p><a style="padding: 8px 12px; background-color: #FF4C4C; color: #FFFFFF; " href="https://g.page/r/CSYy9OjwiyuUEAI/review" >Cliquez ici</a><br /><br />Cordialement,<br /><br /><img src="cid:icon1" alt="Logo"/><br /><br /><b style="color: red;">Service Comptabilité</b><br/>27C rue Leopold Rambaud<br />97490 Sainte-Clotilde<br />Fixe : 0262 40 13 37<br /><a href="mailto:hadjee15@wanadoo.fr" target="_blank" rel="noopener noreferrer" data-auth="NotApplicable"> compta@depannpc.com</a><br /><br /><img src="cid:icon2" alt="Logo"/>';
	break;
}