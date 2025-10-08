<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT b.id,
				c.nom,
				c.prenom,
				c.email,
				c.tel,
				c.numcli,
				b.accompte,
				b.tarif,
				b.commentaire,
				b.status,
				b.dateCreation,
				b.dateCommande,
				b.sign
				FROM commande b left outer join clients c on b.clientID = c.numcli WHERE b.status = 0 OR b.status = 1 
				ORDER BY b.id DESC';
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>