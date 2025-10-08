<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	function roundVal($arr){
        return [round($arr,2)];
    }

    $dateMin = $_GET['dateMin'];
    $dateMax = $_GET['dateMax'];

	$resList = [];

	//Start debut de calcul des rendement des prix par article
	$sumArticleArray = [];
	$idToDesignation = [];

	//Get des article entre date debut et date de fin

	$listArticleGet = $bdd->query("SELECT a.id, a.designation, l.baseHT, l.remise, l.quantite, l.prixArbitraire, l.baseTVA, l.baseTTC, l.baseAchat FROM facture f left outer join bdsav b on f.idBdsav = b.num
		left outer join factureindependant i on f.idFactureIndp = i.id 
		left outer join commande c on f.idCommande = c.id
		left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or c.listID = l.linkID) 
		left outer join article a on l.idArticle = a.id WHERE f.date BETWEEN '$dateMin' AND '$dateMax' ");

	$listArticle = $listArticleGet->fetchAll(PDO::FETCH_ASSOC);

	// Pour chaque element ajouter le montant calculé de chiffre d'affaire à l'id correspondant et creation de l'array des designation en fonction de l'id

	foreach ($listArticle as $key => $value) {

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
			if(!isset($sumArticleArray[$value['id']])){
				$sumArticleArray[$value['id']] = $totalLocal;
				$idToDesignation[$value['id']] = $value['designation'];
			} else {
				$sumArticleArray[$value['id']] = $totalLocal + $sumArticleArray[$value['id']];
			}
		}
	}

	$resultArray = [];
	foreach ($sumArticleArray as $key => $value) {
		array_push($resultArray, array('val'=>$value, 'designation'=>$idToDesignation[$key]));
	}

	//Rangement de la liste resultArray

	$listMontant = array_column($resultArray, 'val');

	array_multisort($listMontant, SORT_DESC, $resultArray);
	if(count($resultArray) < 5 ){
		$result = array_slice($resultArray,0,count($resultArray));
	}
	else {
		$result = array_slice($resultArray,0,5);
	}
	
	print_r(json_encode($result));
?>