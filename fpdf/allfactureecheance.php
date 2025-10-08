<?php
require('fpdf.php');
require_once('./../config/var_nmclt.php');
require_once('./../config/conx.php');

$con = conx_bdd();

//Initialisation
$pdf = new FPDF();

//Initialisation des valeur de la bdd
	define('EURO',chr(128));
	$sql = ($_GET['sql']);
	
    $smt = $con->query($sql);
    $res = $smt->fetchALL();
    $newlistlist = json_encode($res);
    $jsonlistlist = json_decode($newlistlist,true);
    foreach ($jsonlistlist as $k => $je) {
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(true,5);
		if ($je['idbdsav'] > 0) {
			$sql="SELECT * FROM bdsav WHERE num = '{$je['num']}'";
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
		// $str = utf8_decode("Entrée: ");
		// $sizeOfText = $pdf->GetStringWidth($str);
		// $pdf->Cell($sizeOfText,5,$str);
	
		// $pdf->SetFont('Arial','',10);
		// $dateRd = date('d/m/Y', strtotime($sav['daterecup']));
		// $pdf->Cell(10,5, $dateRd, 0, 2 ,'' , false);
	
		//Date de Restitution:
	
		$pdf->SetX(165);
		$pdf->SetFont('Arial','B',10);
		$str = utf8_decode("Resitution: ");
		$sizeOfText = $pdf->GetStringWidth($str);
		$pdf->Cell($sizeOfText,5,$str);
	
		$pdf->SetFont('Arial','B',10);
		$dateRest = date('d/m/Y', strtotime($sav['daterecup']));
		$pdf->Cell(10,5, $dateRest, 0, 2 ,'' , false);
	
		// //Date de rendu:
	
		if(!is_null($sav['dateRendu']) ){
	
			$pdf->SetX(175);
			$pdf->SetFont('Arial','B',10);
			if($sav['etat'] == 'cloturé') {
				$pdf->SetX(169);
				$str = utf8_decode("Cloturé le : ");
			}else {
				$str = utf8_decode("Rendu: ");
			}
			$sizeOfText = $pdf->GetStringWidth($str);
			$pdf->Cell($sizeOfText,5,$str);
			$pdf->SetFont('Arial','',10);
			$dateRendu = date('d/m/Y', strtotime($sav['dateRendu']));
			$pdf->Cell(10,5, $dateRendu, 0, 2 ,'' , false);
		}
	
	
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
		$str = utf8_decode("Facture N°:    ");
		$sizeOfText = $pdf->GetStringWidth($str);
		$pdf->Cell($sizeOfText,2,$str);
	
		$pdf->SetFont('Arial','',18);
		$str = utf8_decode(NFAC.'-' . $sav['idFacture']);
		$sizeOfText = $pdf->GetStringWidth($str);
		$pdf->Cell($sizeOfText,2,$str, 0, 0 ,'' , false);
	
		$pdf->SetFont('Arial','B',12);
		$str = utf8_decode(NSAV.': ' . $sav['num']);
		$sizeOfText = $pdf->GetStringWidth($str);
	
		$pdf->SetX(165);
		$pdf->Cell($sizeOfText+20,2,$str, 0, 2 ,'R' , false);
	
		// Info Matériel:
		$pdf->SetXY(5,$pdf->GetY()+ 2);
		$pdf->SetFont('Arial','',13);
		$str = utf8_decode('Matériel: ');
		$sizeOfText = $pdf->GetStringWidth($str);
		$pdf->Cell($sizeOfText,4,$str);
	
	
		$str = utf8_decode($mach['marque'] . " " . $mach['label'] . " " . $mach['couleur']);
		$sizeOfText = $pdf->GetStringWidth($str);
		$pdf->MultiCell(150,4,$str);
	
	
		// Section de travail
			// Entete
			$totalGlobal = 0;
	
	
			$listID = $sav['factureList'];
	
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
								$TotalRemise += floatval($jsonElem['prixArbitraire']) * $TVA *$jsonElem['quantite']*($remiseVal/100);
							} else { // Cas % UNIQUEMENT
	
								$prixRemise = floatval($prixRemise) * (1 - ($remiseVal/100));
								$TotalRemise += floatval($jsonElem['baseTTC'])*$jsonElem['quantite']*($remiseVal/100)*$TVA;
							}
						}
						else {
							$pdf->Cell($remiseSize,5, utf8_decode(number_format ($jsonElem['remise'],2)).EURO,0,0,'C',false);
	
						
							$HT = floatval($jsonElem['baseHT']);
							$TTC = floatval($jsonElem['baseTTC']);
							$Q = $jsonElem['quantite'];
	
							if($jsonElem['prixArbitraire'] > 0) { // Cas  € ET Prix Arbitraire
								$prixRemise = (floatval($jsonElem['prixArbitraire']) - $remiseVal);
	
								$HT = $jsonElem['prixArbitraire'];
								$TTC = $jsonElem['prixArbitraire']*$TVA;
	
								$TotalRemise += $Q *($TTC-($TVA*($HT-$remiseVal)));
							}
							else { // Cas € UNIQUEMENT
								$prixRemise = (floatval($jsonElem['baseHT']) - $remiseVal);
								$TotalRemise += $Q *($TTC-($TVA*($HT-$remiseVal)));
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
			//Section symptome
			$pdf->SetXY(5, $pdf->GetY()+5 );
			$pdf->SetFont('Arial','B',13);
			$pdf->SetFillColor(200);
			$pdf->Cell($colTravailWidth, 7, utf8_decode("Rappel des symptomes"), 0, 2 ,'C' , true);
	
			$pdf->SetXY(5, $pdf->GetY() + 1);
			$pdf->SetFont('Arial','',10);
			$pdf->MultiCell($colTravailWidth, 4, utf8_decode($sav['sympt']), 0, 'L');
	
	
		// Section Commentaire du Technicien
	
		$pdf->SetXY(5, $pdf->GetY()+3);
		$pdf->SetFont('Arial','B',13);
		$pdf->SetFillColor(200);
		$pdf->Cell($colTravailWidth, 7, utf8_decode("Commentaire du technicien"), 0, 2 ,'C' , true);
	
		//Multicell du commentaire technicien
		$Y1 = $pdf->getY();
		$pdf->setXY(5,$pdf->getY() + 1);
		$pdf->SetFont('Arial','', 10);
		$pdf->MultiCell(200, 4, utf8_decode($sav['avisvend']));
	
		//Garantie
		if( $sav['garanti'] == 'oui' || $sav['cause'] != '' ){
			$pdf->SetXY(5, $pdf->getY()+3);
			$pdf->SetFont('Arial','',13);
			$str = utf8_decode("Réparation sous garantie: ");
			$sizeOfText = $pdf->GetStringWidth($str);
			$pdf->Cell($sizeOfText ,3, $str, 0, 0 ,'L', false);
	
			$pdf->SetFont('Arial','B',13);
			$str = utf8_decode($sav['garanti']);
			$sizeOfText = $pdf->GetStringWidth($str);
			$pdf->Cell($sizeOfText ,3,$str ,0,2);
	
			if(!is_null($sav['cause'])){
				$pdf->SetXY(5,$pdf->GetY() + 2);
				$pdf->SetFont('Arial','', 11);
				$pdf->MultiCell(200, 4, utf8_decode($sav['cause']),0);
			}
		}
		$heightcol1 = $pdf->GetY();
	
	
		$heightCommentaire = 180;
		if($heightcol1> $heightCommentaire){
			$heightCommentaire = $heightcol1;
		}
	
	
		$pdf->SetXY(5, $heightCommentaire+3);
	
	
	
		if($pdf->getY()+77> 291){
			$pdf->AddPage();
		}
		$val1 = $pdf->getY();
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
		$pdf->RoundedRect($pdf->GetX(), $pdf->GetY()+9, 78, $heightOfRect-5, 3, '1234', 'D');
	
		// Devis
	
		$pdf->SetFont('Arial','',12);
		$pdf->SetXY(120,$footerHeight+ 5);
	
	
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
	
	
		// v2.1.1 : solde due
		$idFacture = $sav['idFacture'];
		$getFacture = $con->query("SELECT * FROM facture WHERE id = '$idFacture'");
		$facture = $getFacture->fetch();
	
		$pdf->SetX(120);
		$pdf->SetFont('Arial','B',11);
		$pdf->Cell(60,8, utf8_decode("Solde dû  "),'TLB',0,'R',true);
		$pdf->Cell(25,8, number_format (round($facture['solde'],3),2) . ' ' . EURO,'RTB',2,'R',false);
	
	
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
	
			$pdf->SetX(120);
			$pdf->Multicell(85,5, rtrim($str, '- ' ),1, 'L');
		} 
	
		// Signature
	
		$pdf->SetXY( $startX+3,$H+5);
	
		$pdf->SetFont('Arial','B',12);
		$pdf->Cell(10,5,"Signature: ", 0, 2);
	
		$yPositionSignature = $pdf->GetY();
		$pdf->RoundedRect($pdf->GetX()-1, $pdf->GetY(), 75, 25, 1, '1234', 'D');
	
		//AFFICHAGE DE LA SIGNATURE
		if($sav['signRestitution'] > 0){
			$pdf->Image("../signatures/KOM_".$sav['idFacture'].".png",null,$yPositionSignature +1,73, 23);
		}
	
		$pdf->SetFont('Arial','B',10);
		$pdf->SetXY( 5, $yPositionSignature + 26);
		$pdf->Cell(10,4,utf8_decode("Note importante à l'attention du client : "), 0, 2);
		$pdf->SetFont('Arial','',9);
		$pdf->Multicell(200,4,utf8_decode('A compter de la date indiquée en restitution sur le présent document, le client dispose de 30 jours calendaire, pour demander un réglage
		ou une révision sur la même panne.'));
	
		//Ligne séparation
		$pdf->SetLineWidth(0.3);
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
	
	
		$val2 = $pdf->getY();
		} else if ($je['idFactureIndp'] > 0) {
			$sql="SELECT * FROM factureindependant WHERE id = '{$je['idFactureIndp']}'";
			$result = $con->query($sql);
			$factureIndp = $result->fetch();
			$idClient = $factureIndp['clientID'];
		
			$result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
			$cli = $result3->fetch();
		
			$idFactureIndp = $factureIndp['id'];
			$getFacture = $con->query("SELECT * FROM facture WHERE idFactureIndp = '$idFactureIndp'");
			$facture = $getFacture->fetch();
			$idFacture = $facture['id'];
		
		// Logo
		$pdf->Image("./image/logo2.png", 6 , 4);
		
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
								$TotalRemise += floatval($jsonElem['prixArbitraire']) * $TVA *$jsonElem['quantite']*($remiseVal/100);
							} else { // Cas % UNIQUEMENT
		
								$prixRemise = floatval($prixRemise) * (1 - ($remiseVal/100));
								$TotalRemise += floatval($jsonElem['baseTTC'])*$jsonElem['quantite']*($remiseVal/100)*$TVA;
							}
						}
						else {
							$pdf->Cell($remiseSize,5, utf8_decode(number_format ($jsonElem['remise'],2)).EURO,0,0,'C',false);
		
							
							$HT = floatval($jsonElem['baseHT']);
							$TTC = floatval($jsonElem['baseTTC']);
							$Q = $jsonElem['quantite'];
		
							if($jsonElem['prixArbitraire'] > 0) { // Cas  € ET Prix Arbitraire
								$prixRemise = (floatval($jsonElem['prixArbitraire']) - $remiseVal);
		
								$HT = $jsonElem['prixArbitraire'];
								$TTC = $jsonElem['prixArbitraire']*$TVA;
		
								$TotalRemise += $Q *($TTC-($TVA*($HT-$remiseVal)));
							}
							else { // Cas € UNIQUEMENT
								$prixRemise = (floatval($jsonElem['baseHT']) - $remiseVal);
								$TotalRemise += $Q *($TTC-($TVA*($HT-$remiseVal)));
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
		} else if ($je['idCommande'] > 0) {
			$sql="SELECT * FROM facture WHERE id = '{$je['id']}'";
			$result = $con->query($sql);
			$factureCmd = $result->fetch();
			$getData = $con->query("SELECT * FROM commande WHERE id = ". $je['idCommande']);
			$commandeData = $getData->fetch();
		
			$idClient = $commandeData['clientID'];
		
			$result3 = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
			$cli = $result3->fetch();
		
			$idfactureCmd = $factureCmd['id'];
			$facture = $factureCmd;
			$idFacture = $facture['id'];
		
		// Logo
		$pdf->Image("./image/logo2.png", 6 , 4);
		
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
		$pdf->Cell(50,1,utf8_decode('IBAN : FR76 1010 7001 3200 1380 5276 113'), 0, 0 ,'C', false);
		$pdf->SetX($pdf->GetX()+20);
		$pdf->Cell(50,1,utf8_decode('BIC : BRED FRPP XXX'), 0, 0 ,'C', false);		
		}
}
$pdf->Output();
?>