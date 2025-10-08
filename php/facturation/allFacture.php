<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT f.date,
				f.id,
				c.nom,
				c.prenom,
				c.email,
				c.numcli,
				c.tel,
				f.solde,
				f.montant,
				b.num,
				f.idbdsav,
				f.idFactureIndp,
				f.idCommande,
				b.signRestitution
			  	FROM facture f 
			  	left join bdsav b on f.idbdsav = b.num  
			  	left join factureIndependant i on f.idFactureIndp = i.id 
			  	left join commande h on f.idCommande = h.id 
			  	left join clients c on (b.numcli = c.numcli or i.clientID = c.numcli or h.clientID = c.numcli)
			  	ORDER BY f.id DESC LIMIT 18446744073709551615 OFFSET 200'; // un OFFSET de 200 est mis en place pour compléter le tableau chargé initialement avec les 200 premières factures. Le but et d'avoir un affichage rapide de la page et un chargement async des factures.
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll(PDO::FETCH_ASSOC);
	echo(json_encode($result));
?>