<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT  date,
				id,
				solde,
				montant,
				commentaire
			  	FROM factureachat WHERE societeID ='.$_POST['id'];
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>