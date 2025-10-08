<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT d.date,
				d.id,
				d.commentaire,
				c.nom,
				c.prenom,
				c.numcli,
				c.email,
				c.tel,
				d.tarif,
				d.accompte,
				d.factureID,
				d.sign
			  	FROM devisindependant d  left outer join clients c  on d.clientID = c.numcli
			  	ORDER BY d.id DESC';
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>