<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT b.id,
				c.nom,
				c.prenom,
				c.email,
				c.tel,
				b.accompte,
				b.tarif,
				b.commentaire,
				b.status,
				b.dateCreation,
				b.accompte
				FROM commande b left outer join clients c on b.clientID = c.numcli WHERE b.status = 3 ';
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>