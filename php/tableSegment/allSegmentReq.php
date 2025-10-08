<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$sql="SELECT idsegment, nomsegment, commentaire FROM `segmentation`";
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>