<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$updatePEC = $bdd->prepare("UPDATE bdsav SET sign = 1 WHERE num = :num");

	$result = $updatePEC->execute(array(':num'=>$_POST['id'])); 
	print_r(json_encode($result));
?>