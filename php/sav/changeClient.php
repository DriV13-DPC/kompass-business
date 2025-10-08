<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['bdsavID']) ){
	    $rs2 = changeClientSav( $_POST['bdsavID'], $_POST['newClientId']);

	    echo $rs2;
	}
	else{
		echo 'Erreur';
	}
?>