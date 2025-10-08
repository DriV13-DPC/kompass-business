<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT r.date,
				f.id as idFact,
				s.societe,
				r.montant,
				m.moyen,
				r.id as idReg
				FROM reglement r left outer join moyendepaiement m on r.idMoyen = m.id left outer join factureAchat f on r.idFactureAchat = f.id left outer join fournisseur s on ( f.societeID = s.id ) WHERE idFactureAchat > 0 ';
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>