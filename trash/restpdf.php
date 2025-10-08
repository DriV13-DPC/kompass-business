<?php 
	use setasign\Fpdi\Fpdi;

	require_once('fpdf.php');
	require_once('src/autoload.php');
	require_once('./../config/conx.php');

	$con = conx_bdd();

	$pdf = new Fpdi();
	$pdf->setSourceFile('rest.pdf'); 
	$tpl = $pdf->importPage(1); 
	$pdf->addPage(); 
	$pdf->useTemplate($tpl);

	$pdf->SetFont('Arial','',10);
	$pdf->SetFillColor(255);

	//Mise en place des données SAV
	$q = ($_GET['q']);
	
    $sql="SELECT * FROM bdsav WHERE num = '".$q."'";
    $result = $con->query($sql);
    $sav = $result->fetch();
    $codmach = $sav['codmach'];
    $result2 = $con->query("SELECT * FROM machines WHERE code = '$codmach'");
    $mach = $result2->fetch();
    $telcli = $sav['telcli'];
    $idClient = $sav['numcli'];
    $result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
    $cli = $result3->fetch();
    $codtech = $sav['codtech'];
    $result4 = $con->query("SELECT * FROM vendeurs WHERE code = '$codtech'");
    $vend = $result4->fetch();


	//DATE Restitution
	$pdf->Rect(180, 20.5, 20, 8, 'F');
	$pdf->SetXY(180, 20.5);
	$date = date('d/m/Y', strtotime($sav['dateRestitution']));
	$pdf->Cell(20, 8, $date , 0, 1, 'C');

	

	//NUMERO DE FICHE
	$pdf->SetXY(67.5, 42.5);
	$pdf->SetFont('Arial','B',12);
	$pdf->Rect(67.5, 42.5, 57, 8.5, 'F');
	$pdf->Cell(57, 8.5, $q, 0, 1, 'C');

	$pdf->SetFont('Arial','',10);

	//NUMERO DE TELEPHONE DU CLIENT
	$pdf->SetXY(67.5, 55);
	$pdf->Cell(57, 8, $telcli, 0, 1, 'C');

	//DESCIRPTIF CLIENT
	$pdf->SetFont('Arial','B');
	$pdf->SetXY(46.5, 63);
	$pdf->Cell(78, 7, utf8_decode($cli['nom'] . " " . $cli['prenom']), 0, 1, 'C');
	$pdf->SetFont('Arial','',10);
	$pdf->SetXY(46.5, 71);
	$pdf->MultiCell(78, 3, utf8_decode($cli['adresse'] . ", " . $cli['cp'] . " " . $cli['ville']), 0, 'C');
	$pdf->SetXY(46.5, 79.5);
	$pdf->Cell(53, 7, $cli['email'], 0, 1, 'C');
	$pdf->Rect(102, 79.5, 22, 6.5, 'F');
	$pdf->SetFont('Arial','B');
	$pdf->SetXY(102, 79.5);
	$pdf->Cell(22.5, 7, 'Client' . " " . $cli['numcli'] , 0, 1, 'C');

	//CODE ET NOM VENDEUR
	$pdf->SetFont('Arial','',10);
	$pdf->Rect(6, 88, 19.4, 7, 'F');
	$pdf->SetXY(124.5, 91);
	$pdf->Cell(17.5, 4.5, $codtech , 0, 1, 'C');
	$pdf->Rect(142, 91.5, 57.5, 3.5, 'F');
	$pdf->SetXY(142, 91);
	$pdf->Cell(57.5, 4.5, utf8_decode($vend['nom'] . " " . $vend['prenom']) , 0, 1, 'C');

	//CODE MACHINE
	$pdf->SetXY(5, 109);
	$pdf->Cell(20, 38,utf8_decode($sav['codmach']), 0, 1, 'C');

	//DESCRIPTIF MACHINE
	$pdf->SetXY(25, 109);
	$pdf->Cell(71, 38, utf8_decode($mach['marque'] . " " . $mach['label'] . " " . $mach['couleur']), 0, 1, 'C');

	//SYMPTOME MACHINE
	$text = $sav['sympt'];
	$plus = (int)(strlen($text) / 42) * 1.7;
	$pdf->SetXY(96, 126 - $plus);
	$pdf->MultiCell(103.5, 4, utf8_decode($text), 0, 'C');

	//BATTERIE
	$pdf->SetXY(76,152);
	$pdf->Cell(20,6, utf8_decode($sav['bat']), 0, 1 ,'C');

	//CHARGEUR
	$pdf->SetXY(76,158);
	$pdf->Cell(20,6, utf8_decode($sav['chargeur']), 0, 1 ,'C');

	//ACCESSOIRES
	$pdf->SetXY(76,164);
	$pdf->Cell(123.5,8, utf8_decode($sav['accessoire']), 0, 1 ,'C');

	//COMMENTAIRE TECHNICIEN
	$text2 = $sav['avisvend'];
	$plus2 = (int)(strlen($text2) / 100) * 1.5;
	$pdf->setXY(5, 187.5 - $plus2);
	$pdf->MultiCell(194.5,4, utf8_decode($text2), 0 ,'C');

	//GARANTI
	$pdf->setXY(143, 208);
	$pdf->Cell(20, 4, utf8_decode($sav['garanti']), 0, 1 ,'C');

	//TARIF
	$pdf->setXY(179, 208);
	$pdf->Cell(20, 4, utf8_decode($sav['tarif'] . " " . "euros"), 0, 1 ,'C');

	//CAUSE DE NON APPLICATION GARANTI
	$pdf->setXY(5, 217);
	$pdf->Cell(194.5,9, utf8_decode($sav['cause']), 0, 1 ,'C');


	$pdf->output('rest.pdf', 'I');
 ?>