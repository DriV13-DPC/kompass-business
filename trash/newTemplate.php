<?php
require('fpdf.php');
require_once('./../config/conx.php');

$con = conx_bdd();

//Initialisation
$pdf = new FPDF();
$pdf->AddPage();


//Initialisation des valeur de la bdd
	$q = ($_GET['q']);
	
    $sql="SELECT * FROM bdsav WHERE num = '".$q."'";
    $result = $con->query($sql);
    $sav = $result->fetch();
    $codmach = $sav['codmach'];
    $idClient = $sav['numcli'];
    $codtech = $sav['codtech'];

    $result2 = $con->query("SELECT * FROM machines WHERE code = '$codmach'");
    $mach = $result2->fetch();

    $result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
    $cli = $result3->fetch();
    
    $result4 = $con->query("SELECT * FROM vendeurs WHERE code = '$codtech'");
    $vend = $result4->fetch();

// Logo
$pdf->Image("./image/logo.png", 7 , 4);

// Entete
$pdf->SetFont('Arial','',15);
$pdf->SetXY(5, 34);
$pdf->Write(5, "27C rue Leopold Rambaud \n 97490 Ste Clotilde");

$pdf->SetXY(17, 45);
$pdf->Cell(20, 5, ' 0262 40 13 37' );
$pdf->Image("./image/phone.png", 13, 45);

// Info Client

$pdf->SetFont('Arial','B', 13);
$pdf->SetXY(115, 20);
$pdf->SetFillColor(100);
$pdf->Cell(78,8, utf8_decode($cli['nom'] . " " . $cli['prenom']), 0, 2 ,'' , false);

$pdf->SetFont('Arial','', 11);
$startX = $pdf->GetX();
$pdf->MultiCell(75, 5, utf8_decode($cli['adresse'] . ", " . $cli['cp'] . " " . $cli['ville']), 0,'L' , false);
$pdf->SetX($startX);
$pdf->Cell(60,9, utf8_decode($cli['tel']), 0, 2 ,'' , false);
$pdf->Cell(60,4, utf8_decode($cli['email']), 0, 2 ,'' , false);

// Date de récupération:

$pdf->SetXY(175,5);
$pdf->SetFont('Arial','B',10);
$str = utf8_decode("Entrée: ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,5,$str);

$pdf->SetFont('Arial','',10);
$dateRd = date('d/m/Y', strtotime($sav['daterecup']));
$pdf->Cell(10,5, $dateRd, 0, 2 ,'' , false);

//Date de Restitution:

$pdf->SetX(169);
$pdf->SetFont('Arial','B',10);
$str = utf8_decode("Resitution: ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,5,$str);

$pdf->SetFont('Arial','',10);
$dateRest = date('d/m/Y', strtotime($sav['daterecup']));
$pdf->Cell(10,5, $dateRest, 0, 2 ,'' , false);

//Date de rendu:

$pdf->SetX(175);
$pdf->SetFont('Arial','B',10);
$str = utf8_decode("Rendu: ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,5,$str);

$pdf->SetFont('Arial','',10);
$dateRendu = date('d/m/Y', strtotime($sav['dateRendu']));
$pdf->Cell(10,5, $dateRendu, 0, 2 ,'' , false);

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
$str = utf8_decode("Fiche de restitution N°:    ");
$sizeOfText = $pdf->GetStringWidth($str);
$pdf->Cell($sizeOfText,2,$str);

$pdf->SetFont('Arial','',18);
$str = utf8_decode($sav['num']);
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

// Section de travail
	// Entete
	$contentHeight = $pdf->GetY() + 3;
	$colTravailWidth = 125;
	$pdf->SetXY(5, $contentHeight);
	$pdf->SetFont('Arial','B',13);
	$pdf->SetFillColor(175);
	$pdf->Cell($colTravailWidth, 8, utf8_decode("Travaux effectués"), 0, 2 ,'C' , true);

	//Partie A via les éléments standards
	$pdf->SetFont('Arial','',10.5);
	$arrayTravaux = array(
		[ 'nom' => "Changement d'alimentation 1",
		'id' => 1
		],[ 'nom' => "Changement 2",
		'id' => 1
		],[ 'nom' => "Changement 1",
		'id' => 1
		],[ 'nom' => "Changement 2",
		'id' => 1
		],[ 'nom' => "Changement 1",
		'id' => 1
		],[ 'nom' => "Changement 2",
		'id' => 1
		],[ 'nom' => "Changement 1",
		'id' => 1
		],[ 'nom' => "Changement 2",
		'id' => 1
		],[ 'nom' => "Changement 1",
		'id' => 1
		],[ 'nom' => "Changement 2",
		'id' => 1
		],[ 'nom' => "Changement 3",
		'id' => 1
		],[ 'nom' => "Changement 4",
		'id' => 1
		],[ 'nom' => "Changement 5",
		'id' => 1
		],[ 'nom' => "Changement 6",
		'id' => 1
		],[ 'nom' => "Changement 7",
		'id' => 1
		],[ 'nom' => "Changement 8",
		'id' => 1
		],[ 'nom' => "Changement 9",
		'id' => 1
		],
		[ 'nom' => "Récupération de données",
		 'id' => "2" ]
	);
	$strFromArrayTravaux = '';
	for( $i = 0 ; $i < count($arrayTravaux); $i++ ) {
		$str = utf8_decode('- ' . $arrayTravaux[$i]['nom'] );
		$pdf->Cell($colTravailWidth,5,$str, 0, 2 ,'');
	}

	//Section symptome
	$pdf->SetXY(5, $pdf->GetY()+3 );
	$pdf->SetFont('Arial','B',13);
	$pdf->SetFillColor(175);
	$pdf->Cell($colTravailWidth, 8, utf8_decode("Symptome"), 0, 2 ,'C' , true);

	$pdf->SetXY(5, $pdf->GetY() + 2);
	$pdf->SetFont('Arial','',10.5);
	$pdf->MultiCell($colTravailWidth, 3.5, utf8_decode($sav['sympt']), 0, 'L');
	$heightcol1 = $pdf->GetY();

// Section information additionnels

$optionalColWidth = 65;
$pdf->SetXY(140, $contentHeight);
$pdf->SetFont('Arial','B',13);
$pdf->Cell($optionalColWidth, 8, utf8_decode("Information Complémentaire"), 0, 2 ,'C' , true);

$Y1 = $pdf->GetY();
$pdf->SetXY($pdf->GetX()+1, $pdf->GetY()+4);

$additionnalContent = "Lorem ipsum dolor sit amet, posuere commodo massa. Sed sit amet fermentum erat, id convallis mauris. Mauris at ullamcorper velit, a consequat dolor nisi..Lorem ipsum dolor sit amet, posuere commodo massa. Sed sit amet fermentum erat, id convallis mauris. Mauris at ullamcorper velit, a consequat dolor nisi..Lorem ipsum dolor sit amet, posuere commodo massa. Sed sit amet fermentum erat, id convallis mauris. Mauris at ullamcorper velit, a consequat dolor nisi..	Lorem ipsum dolor sit amet, posuere commodo massa. .";

$pdf->SetFont('Arial','', 10);
$pdf->MultiCell($optionalColWidth-2, 4, utf8_decode($additionnalContent),0, 'L');
$H = $pdf->GetY();
$heightCol2 = $H;
$heightOfRect= $H - $Y1;

$pdf->SetXY(140, $contentHeight);
$pdf->RoundedRect($pdf->GetX(), $pdf->GetY()+9, $optionalColWidth, $heightOfRect+1, 3, '1234', 'D'); //Création du contour du contenus additionnel en fonction de la taille du contenus




// Section Commentaire du Technicien

$heightCommentaire = 180;
if($heightcol1> $heightCommentaire || $heightCol2 > $heightCommentaire){
	if($heightCol2 > $heightcol1){
		$heightCommentaire = $heightCol2;
	} else {
		$heightCommentaire = $heightcol1;
	}
}


$pdf->SetXY(5, $heightCommentaire +5);
$pdf->SetFont('Arial','',13);
$pdf->Cell($colTravailWidth , 8, "Commentaire Technicien :", 0, 2 ,'L', false);

//Création du tableau de commentaire Technicien
$Y1 = $pdf->getY();
$pdf->SetFont('Arial','', 10);
$pdf->MultiCell(200, 4, utf8_decode($sav['avisvend']));
$pdf->ln();

//Garantie

$pdf->SetX(5);
$pdf->SetFont('Arial','',13);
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
$sizeOfText = $pdf->GetStringWidth($sav['tarif']);
if($sizeOfText>1){
	$str=$sav['tarif'] . ' euros';
}
$pdf->Cell(22,8, utf8_decode($str),0,0,'C');

// Signature

$pdf->SetXY( 130,$footerHeight);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,5,"Signature: ", 0, 2);

$pdf->RoundedRect($pdf->GetX()-1, $pdf->GetY(), 75, 25, 1, '1234', 'D');




$pdf->Output();
?>