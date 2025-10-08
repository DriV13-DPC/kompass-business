
<?php


    require_once('./../../config/conx.php');
    $bdd = conx_bdd();

    $dateMin = $_GET['dateMin'];
    $dateMax = $_GET['dateMax'];
    
    $listSegGet = $bdd->query("SELECT c.segment, a.id, a.designation, l.baseHT, l.remise, l.quantite, l.prixArbitraire, l.baseTVA, l.baseTTC, l.baseAchat FROM facture f 
    left outer join bdsav b on f.idBdsav = b.num 
    left outer join factureindependant i on f.idFactureIndp = i.id 
    left outer join commande h on f.idCommande = h.id 
    left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or h.listID = l.linkID) 
    left outer join clients c on (b.numcli = c.numcli or i.clientID = c.numcli or h.clientID = c.numcli ) 
    left outer join article a on l.idArticle = a.id 
    WHERE f.date BETWEEN '$dateMin' AND '$dateMax' ");

    $listSeg = $listSegGet->fetchAll(PDO::FETCH_ASSOC);

    foreach ($listSeg as $key => $value) {

		$prix = floatval($value['baseHT']);
		$remiseVal = floatval($value['remise']);
		$TVA = 1 + (floatval($value['baseTVA']))/100;

		if($remiseVal > 0){
			if(strpos($value['remise'], '%')){
				if($value['prixArbitraire'] > 0) { // Cas  % ET Prix Arbitraire

					$prix = floatval($value['prixArbitraire']) * (1 - ($remiseVal/100));

				} else { 						   // Cas % UNIQUEMENT

					$prix = floatval($prix) * (1 - ($remiseVal/100));
				}
			}
			else {
				$HT = floatval($value['baseHT']);
				$TTC = floatval($value['baseTTC']);
				$Q = $value['quantite'];

				if($value['prixArbitraire'] > 0) { // Cas  € ET Prix Arbitraire
					$prix = (floatval($value['prixArbitraire']) - $remiseVal);

					$HT = $value['prixArbitraire'];
					$TTC = $value['prixArbitraire']*$TVA;

				}
				else { // Cas € UNIQUEMENT
					$prix = (floatval($value['baseHT']) - $remiseVal);
				}
			}
		}
		else{
			if($value['prixArbitraire'] > 0) {
				$prix = floatval($value['prixArbitraire']);
			}
			else{
				
			}
		}

	 	// POUR PRENDRE EN COMPTE UNIQUEMENT LE BENEFICE
		$totalLocal = floatval ($prix)*$value['quantite']*$TVA - floatval($value['baseAchat'])*$value['quantite'];

		if(!is_null($value['id'])){
			if(!isset($sumArticleArray[$value['segment']])){
				$sumArticleArray[$value['segment']] = $totalLocal;
				$idToDesignation[$value['segment']] = ($value['segment'] ? $value['segment'] : 'Non attribué');
			} else {
				$sumArticleArray[$value['segment']] = $totalLocal + $sumArticleArray[$value['segment']];
			}
		}
	}

	$resultArray = [];
	foreach ($sumArticleArray as $key => $value) {
        array_push($resultArray, array('val'=>$value, 'segment'=>$idToDesignation[$key]));
        

	}

	//Rangement de la liste resultArray
    
	$listMontant = array_column($resultArray, 'val');

	array_multisort($listMontant, SORT_DESC, $resultArray);
    
    if(count($resultArray) < 6 ){
		$result = array_slice($resultArray,0,count($resultArray));
	}
	else {
		$result = array_slice($resultArray,0,6);
	}

    print_r(json_encode($result));
?>