<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	$updatePEC = $bdd->prepare("UPDATE devisindependant SET sign = 1 WHERE id = :id");

	$result = $updatePEC->execute(array(':id'=>$_POST['id'])); 
	print_r(json_encode($result));
?>