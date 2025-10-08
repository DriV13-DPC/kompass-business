<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['devisID']) ){
	    $rs2 = changeClientDevis( $_POST['devisID'], $_POST['newClientId']);
	    echo $rs2;
	}
	else{
		echo 'Erreur';
	}
?>