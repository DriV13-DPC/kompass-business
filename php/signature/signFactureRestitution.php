<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$updatePEC = $bdd->prepare("UPDATE bdsav SET signRestitution = 1 WHERE num = :id");

	$result = $updatePEC->execute(array(':id'=>$_POST['id'])); 
	print_r(json_encode($result));
?>