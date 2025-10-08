<?php 
	require_once('./../../config/conx.php');

    $bdd = conx_bdd();

	function roundVal($arr){
        return [round($arr['montant'],2),$arr['date']];
    }

	$baseSql = "SELECT SUM(montant) as montant, date FROM facture";
	$resList = [];

	//Get montant journalier
	$jourGet = $bdd->query($baseSql.' WHERE date = \''. date('Y-m-d').'\' ');
	$jour = $jourGet->fetch(PDO::FETCH_ASSOC);

	//Get montant Hebdo
	$semaineGet = $bdd->query($baseSql.' WHERE WEEK(NOW()) = WEEK(date) AND YEAR(NOW()) = YEAR(date)');
	$semaine = $semaineGet->fetch(PDO::FETCH_ASSOC);

	//Get montant Mensuel
	$moisGet = $bdd->query($baseSql.' WHERE MONTH(NOW()) = MONTH(date) AND YEAR(NOW()) = YEAR(date)');
	$mois = $moisGet->fetch(PDO::FETCH_ASSOC);

	//Get montant Annuel
	$yearGet = $bdd->query($baseSql.' WHERE YEAR(NOW()) = YEAR(date)');
	$year = $yearGet->fetch(PDO::FETCH_ASSOC);


	array_push( $resList, $jour, $semaine, $mois, $year);

    $allConvertedItems = array_map('roundVal', $resList);
	print_r(json_encode($allConvertedItems));
?>