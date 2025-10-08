<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

    $id = $_POST['id'];
	$sql='SELECT * FROM bdsav b left outer join clients c  on b.numcli = c.numcli left outer join machines m on b.codmach = m.code  WHERE (etat = "PEC" OR etat = "pret") AND c.numcli = ' . $id;
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll();
	print_r(json_encode($result));
?>