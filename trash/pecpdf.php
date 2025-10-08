<?php 
	use setasign\Fpdi\Fpdi;

	require_once('fpdf.php');
	require_once('src/autoload.php');
	require_once('./../config/conx.php');

	$con = conx_bdd();

	$pdf = new Fpdi();
	$pdf->setSourceFile('pec.pdf'); 
	$tpl = $pdf->importPage(1); 
	$pdf->addPage(); 
	$pdf->useTemplate($tpl);

	//Mise en place des données SAV
	$q = ($_GET['q']);
	
    $sql="SELECT * FROM bdsav WHERE num = '$q' ";
    $result = $con->query($sql);
    $sav = $result->fetch();
//var_dump($sql);
    $codmach = $sav['codmach'];
    $result2 = $con->query("SELECT * FROM machines WHERE code = '$codmach'");
    $mach = $result2->fetch();
    $telcli = $sav['telcli'];
    $idClient = $sav['numcli'];
    $result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
    $cli = $result3->fetch();
    $codvend = $sav['codvend'];
    $result4 = $con->query("SELECT * FROM vendeurs WHERE code = '$codvend'");
    $vend = $result4->fetch();

	$pdf->SetFont('Arial','',10);
	$pdf->SetFillColor(255);

	//DATE
	$pdf->Rect(173, 19.5, 20, 8, 'F');
	$pdf->SetXY(173, 19.5);
	$date = date('d/m/Y', strtotime($sav['daterecup']));
	$pdf->Cell(20, 8, $date , 0, 1, 'C');

	//NUMERO DE FICHE
	$pdf->SetXY(69.5, 42);
	$pdf->SetFont('Arial','B',12);
	$pdf->Rect(69.5, 42, 52, 8, 'F');
	$pdf->Cell(52, 8, $q, 0, 1, 'C');

	$pdf->SetFont('Arial','',10);

	//NUMERO DE TELEPHONE DU CLIENT
	$pdf->SetXY(69.5, 54);
	$pdf->Cell(52, 8, utf8_decode($telcli), 0, 1, 'C');

	//DESCIRPTIF CLIENT
	$pdf->SetFont('Arial','B');
	$pdf->SetXY(48, 62);
	$pdf->Cell(73.5, 7, utf8_decode($cli['nom'] . " " . $cli['prenom']), 0, 1, 'C');
	$pdf->SetFont('Arial','',10);
	$pdf->SetXY(48, 70);
	$pdf->MultiCell(73.5, 3, utf8_decode($cli['adresse'] . ", " . $cli['cp'] . " " . $cli['ville']), 0, 'C');
	$pdf->SetXY(48, 78.5);
	$pdf->Cell(53, 7, $cli['email'], 0, 1, 'C');
	$pdf->Rect(102, 78, 19.4, 7, 'F');
	$pdf->SetFont('Arial','B');
	$pdf->SetXY(102, 78.5);
	$pdf->Cell(19.5, 7, utf8_decode('Client' . " " . $cli['numcli']), 0, 1, 'C');

	//CODE VENDEUR
	$pdf->SetFont('Arial','',10);
	$pdf->SetXY(27, 90);
	$pdf->Cell(20.7, 5, utf8_decode($codvend), 0, 1, 'C');

	//NOM VENDEUR
	$pdf->Rect(48.4, 90.5, 73, 3.5, 'F');
	$pdf->SetXY(48, 90);
	$pdf->Cell(73.5, 4.5, utf8_decode($vend['nom'] . " " . $vend['prenom']), 0, 1, 'C');

	//CODE MACHINE
	$pdf->SetXY(6.5, 108.5);
	$pdf->Cell(20, 43, utf8_decode($sav['codmach']), 0, 1, 'C');

	//DESCRIPTIF MACHINE
	$pdf->SetXY(26.5, 108.5);
	$pdf->Cell(70.5, 43, utf8_decode($mach['marque'] . " " . $mach['label'] . " " . $mach['couleur']), 0, 1, 'C');

	//SYMPTOME MACHINE
	$text = $sav['sympt'];
	$plus = (int)(strlen($text) / 42) * 1.5;
	$pdf->SetXY(97, 128.5 - $plus);
	$pdf->MultiCell(95, 4, utf8_decode($text), 0, 'C');

	//BATTERIE
	$pdf->SetXY(69.5, 158);
	$pdf->Cell(28, 6.5, utf8_decode($sav['bat']), 0, 1, 'C');

	//CHARGEUR
	$pdf->SetXY(69.5, 164.5);
	$pdf->Cell(28, 6.5, utf8_decode($sav['chargeur']), 0, 1, 'C');

	//ACCESSOIRES
	$pdf->SetXY(69.5, 171);
	$pdf->Cell(122.5, 6.5, utf8_decode($sav['accessoire']), 0, 1, 'C');


	$pdf->output('pec' . $q . '.pdf', 'I');
?>