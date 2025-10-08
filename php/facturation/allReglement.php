<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT r.date,
				f.id as idFact,
				c.nom,
				c.prenom,
				r.montant,
				m.moyen,
				r.devisAccompteID as idDevis,
				r.idBonCmd as idBonCmd,
				r.id as idReg,
				f.idBdsav as idFactureSAV,
				f.idFactureIndp as idFactureIndp,
				f.idCommande as idFactureCmd
				FROM reglement r left outer join moyendepaiement m on r.idMoyen = m.id left outer join facture f on r.idFact = f.id left outer join devisIndependant d on d.id = r.devisAccompteID left outer join factureIndependant i on f.idFactureIndp = i.id left outer join bdsav b  on f.idbdsav = b.num left outer join commande cmd on (r.idBonCmd = cmd.id or f.idCommande = cmd.id ) left outer join clients c on ( b.numcli = c.numcli or d.clientID = c.numcli or i.clientID = c.numcli or cmd.clientID = c.numcli) WHERE idFact > 0 OR devisAccompteID > 0 OR idBonCmd > 0';
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>