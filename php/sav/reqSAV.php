<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql='SELECT b.numcli,
 				b.codmach,
 				b.etat,
 				b.num,
 				DATE_FORMAT(b.daterecup, "%d/%m/%Y") as daterecup,
 				c.nom,
 				c.prenom,
				c.numcli,
 				m.marque,
 				m.label,
 				m.couleur,
 				DATE_FORMAT(b.dateRestitution, "%d/%m/%Y") as dateRestitution,
 				DATE_FORMAT(b.dateRendu, "%d/%m/%Y") as dateRendu,
 				b.mdpwindows,
 				b.sympt
	 				  FROM bdsav b left outer join clients c  on b.numcli = c.numcli left outer join machines m  on b.codmach = m.code WHERE etat = "Restitué" OR etat = "pret" OR etat = "cloturé"';
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>