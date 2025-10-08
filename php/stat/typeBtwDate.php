<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	function removeNull($arr){
		return !is_null($arr['type']);
    }


    $dateMin = $_GET['dateMin'];
    $dateMax = $_GET['dateMax'];

    $sumService = 0;
    $sumMateriel = 0;

	$resList = [];

	// Nombre d'article vendu par type

	$typeVenduGet = $bdd->query("SELECT a.id, a.designation, l.baseHT, l.remise, l.quantite, l.prixArbitraire, l.baseTVA, l.baseTTC, a.type FROM facture f 
		left outer join bdsav b on f.idBdsav = b.num 
		left outer join factureindependant i on f.idFactureIndp = i.id 
		left outer join commande c on f.idCommande = c.id 
		left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or c.listID = l.linkID) 
		left outer join article a on l.idArticle = a.id 

		WHERE f.date BETWEEN '$dateMin' AND '$dateMax'")	;

	$typeVendu = $typeVenduGet->fetchAll(PDO::FETCH_ASSOC);

	foreach ($typeVendu as $key => $value) {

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
		}
		$totalLocal = floatval ($prix)*$value['quantite']*$TVA;
		if(!is_null($value['id'])){
			if($value['type'] == 'Service'){
				$sumService =$sumService + $totalLocal;
			} else if ($value['type'] == 'Materiel'){
				$sumMateriel = $sumMateriel + $totalLocal;
			}
		}
		
	}
	array_push( $resList, [$sumService,'Service'], [$sumMateriel, 'Materiel'] );

	print_r(json_encode($resList));
?>