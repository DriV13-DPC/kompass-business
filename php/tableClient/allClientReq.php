<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	// Réorganiser l'ordre des colonnes pour correspondre à DataTables
	$sql="SELECT c.numcli, c.tel, c.nom, c.prenom, c.adresse, c.cp, c.ville, c.email, c.remise, c.segment, c.email_cc, m.montant  FROM clients c left outer join 
		 (SELECT SUM(f.solde) as montant,
		 		c.numcli as numcli
		 		 FROM facture f  left outer join bdsav b  on f.idbdsav = b.num  left outer join factureIndependant i on f.idFactureIndp = i.id left outer join commande h on f.idCommande = h.id left outer join clients c  on ( b.numcli = c.numcli or i.clientID = c.numcli or h.clientID = c.numcli) GROUP BY c.numcli 
 		) as m on c.numcli = m.numcli";
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>