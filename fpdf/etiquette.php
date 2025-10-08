<?php 
	use setasign\Fpdi\Fpdi;

	require_once('fpdf.php');
	require_once('src/autoload.php');
	require_once('./../config/conx.php');

	$con = conx_bdd();

	$pdf = new Fpdi('L', 'mm', array(38, 19.3));
	if(isset($_GET['q']))
	{
		$q = $_GET['q'];
		
	    $sql="SELECT * FROM bdsav WHERE num = '".$q."'";
	    $result = $con->query($sql);
   		$sav = $result->fetch();
    	$idClient = $sav['numcli'];
	    $result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
	    $cli = $result3->fetch();

   		$telcli = $cli['tel'];

		$pdf->SetFont('Arial','',10);
		$pdf->SetTopMargin(0);
		$pdf->SetXY(0,0);
		$tel = substr($telcli,0,2) . ' ' . substr($telcli,2,2) . ' ' . substr($telcli,4,2) . ' ' . substr($telcli,6,2) . ' ' . substr($telcli,8,2);
		$pdf->Cell(26,9.65, $tel, 0, 1, 'C');
		$pdf->SetFont('Arial','B',13);
		$pdf->SetAutoPageBreak(0);
		$pdf->SetXY(26,0);
		$pdf->Cell(12,9.65, $q, 0 , 1, 'C');
		$text = $cli['nom'] . ' ' . $cli['prenom'];
		$size = (strlen($text) > 27 ? 7 : (strlen($text) <= 26 ? 9 : (strlen($text) <= 22 ? 11 : (strlen($text) <= 18 ? 13 : (strlen($text) <= 14 ? 15 : 18 )))));
		$pdf->SetFont('Arial','', $size);
		$pdf->SetXY(0,9.65);
		$pdf->Cell(38,9.65, utf8_decode($text), 0, 1, 'C');
	}
	else
	{
		$pdf->SetFont('Arial','',10);
		$pdf->SetTopMargin(0);
		$pdf->SetXY(0,0);
		$pdf->Cell(38,19.3, "Aucune info",0,1,"C");
	}
	

	
	$pdf->Output();
?>