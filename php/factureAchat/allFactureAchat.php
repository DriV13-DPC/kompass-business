<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT a.date,
				a.id,
				f.societe,
				f.email,
				f.tel,
				a.solde,
				a.montant,
				a.commentaire
			  	FROM factureachat a left outer join fournisseur f  on a.societeID = f.id';
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>