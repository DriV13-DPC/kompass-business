<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();
	
	$sql = 'SELECT h.id, a.designation, h.quantite, h.entre,  h.date, h.article	FROM historique h left outer join article a  on h.article = a.id ';
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>