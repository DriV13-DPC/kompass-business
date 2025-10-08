<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	function roundVal($arr){
        return [round($arr,2)];
    }

    $dateMin = $_GET['dateMin'];
    $dateMax = $_GET['dateMax'];

	$resList = [];

	//Get CA entre deux date
	$chiffreAffaireGet = $bdd->query("SELECT SUM(montant) as montant FROM facture WHERE date BETWEEN '$dateMin' AND '$dateMax' ");
	$CA = $chiffreAffaireGet->fetch(PDO::FETCH_ASSOC);

	$achatSGet = $bdd->query("SELECT SUM(l.baseAchat) as montantAchat FROM facture f left outer join bdsav b on f.idBdsav = b.num left outer join
		factureindependant i on f.idFactureIndp = i.id left outer join commande c on f.idCommande = c.id left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or c.listID = l.linkID) WHERE f.date BETWEEN '$dateMin' AND '$dateMax'");

	$achatS = $achatSGet->fetch()['montantAchat'];
	$BN = $CA['montant']- $achatS;

	$CaNonEncaisseGet = $bdd->query("SELECT SUM(solde) as solde FROM facture WHERE date BETWEEN '$dateMin' AND '$dateMax'");

	$CaNonEncaisse = $CaNonEncaisseGet->fetch();

	array_push( $resList,floatval($CA['montant']), $BN, floatval($CaNonEncaisse['solde']));

    $allConvertedItems = array_map('roundVal', $resList);
	print_r(json_encode($allConvertedItems));
?>