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
	$idToName = [];

	//Get des article entre date debut et date de fin

	$chiffreAffaireByClient = $bdd->query("SELECT SUM(f.montant) as CA, c.nom, c.prenom, c.numcli FROM facture f
		left outer join bdsav b on f.idBdsav = b.num
		left outer join factureindependant i on f.idFactureIndp = i.id 
		left outer join commande h on f.idCommande = h.id
		left outer join clients c on (b.numcli = c.numcli or i.clientID = c.numcli or h.clientID = c.numcli )

		WHERE f.date BETWEEN '$dateMin' AND '$dateMax' GROUP BY c.numcli ");

	$listClient = $chiffreAffaireByClient->fetchAll(PDO::FETCH_ASSOC);


	// Creation de l'array de résultat

	$resultArray = [];
	foreach ($listClient as $key => $value) {
			array_push($resultArray, array('val'=>$value['CA'], 'nom'=>$value['nom'] .' '. $value['prenom']));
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