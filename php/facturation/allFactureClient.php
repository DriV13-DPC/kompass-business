<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$id = $_POST['id'];
	$sql='SELECT  f.date,
	f.id,
	f.solde,
	f.montant,
	b.avisvend,
	f.idbdsav,
	f.idFactureIndp,
	f.idCommande,
	b.signRestitution,
	c.nom,
	b.num,
	i.commentaire,
	c.prenom
	FROM facture f left outer join bdsav b  on f.idbdsav = b.num  left outer join factureIndependant i on f.idFactureIndp = i.id left outer join commande h on f.idCommande = h.id left outer join clients c  on ( b.numcli = c.numcli or i.clientID = c.numcli or h.clientID = c.numcli) where c.numcli =' . $id;
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>