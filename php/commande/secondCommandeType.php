<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT b.id,
				c.nom,
				c.prenom,
				c.email,
				c.numcli,
				c.tel,
				b.commentaire,
				b.status,
				b.dateCommande,
				b.dateArrive,
				b.factureID,
				f.solde,
				f.montant
				FROM commande b left outer join clients c on b.clientID = c.numcli left outer join facture f on b.factureID = f.id WHERE b.status = 2 OR b.status = 4';
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>