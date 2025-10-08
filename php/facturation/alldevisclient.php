<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

    $id = $_POST['id'];
	$sql='SELECT d.date,
				d.id,
				d.commentaire,
				c.nom,
				c.prenom,
				c.email,
				c.tel,
				d.tarif,
				d.accompte,
				d.factureID,
				d.sign
			  	FROM devisindependant d  left outer join clients c  on d.clientID = c.numcli where c.numcli = ' . $id;
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>