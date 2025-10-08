<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['commandeID']) ){
	    $rs2 = changeClientCommande( $_POST['commandeID'], $_POST['newClientId']);
	    echo $rs2;
	}
	else{
		echo 'Erreur';
	}
?>