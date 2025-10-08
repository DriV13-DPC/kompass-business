<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	function roundVal($arr){
        return [round($arr,2)];
    }

    $dateMin = $_GET['dateMin'];
    $dateMax = $_GET['dateMax'];

	$resList = [];

	// Generation des valeurs d'achat pour chaque client
	$valBaseAchatDuClientGet = $bdd->query(
		"SELECT SUM(l.baseAchat*l.quantite) as valeurAchat, cl.numcli FROM facture f 
		left outer join bdsav b on f.idBdsav = b.num 
		left outer join factureindependant i on f.idFactureIndp = i.id 
		left outer join commande c on f.idCommande = c.id 
		left outer join clients cl on (b.numcli = cl.numcli or i.clientID = cl.numcli or c.clientID = cl.numcli)
		left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or c.listID = l.linkID)

		WHERE 
			f.date BETWEEN '$dateMin' AND '$dateMax'

		GROUP BY cl.numcli");

	$tempFetch = $valBaseAchatDuClientGet->fetchAll(PDO::FETCH_ASSOC);

	$valeurAchatByClient = [];

	foreach ($tempFetch as $key => $value) {
		$valeurAchatByClient[$value['numcli']] = $value['valeurAchat'];
	}
	// Association des info chiffre d'affaire et prix d'achat des articles par clients

	$resultArray = [];
	foreach ($valeurAchatByClient as $key => $value) {

		//Get des CA entre date debut et date de fin par client

		$chiffreAffaireByClientGet = $bdd->query("SELECT SUM(f.montant) as CA, c.nom, c.prenom FROM facture f
			left outer join bdsav b on f.idBdsav = b.num
			left outer join factureindependant i on f.idFactureIndp = i.id 
			left outer join commande h on  f.idCommande = h.id
			left outer join clients c on (b.numcli = c.numcli or i.clientID = c.numcli or h.clientID = c.numcli )

			WHERE f.date BETWEEN '$dateMin' AND '$dateMax' AND c.numcli =  '$key' ");

		$dataCA = $chiffreAffaireByClientGet->fetch(PDO::FETCH_ASSOC);

		if(!is_null($dataCA['CA'])){
			array_push($resultArray, array('val'=>$dataCA['CA'] - $value, 'nom'=>$dataCA['nom'] .' '. $dataCA['prenom']));
		}

	}

	//Rangement de la liste chiffreAffaireByClient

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