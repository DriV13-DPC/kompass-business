<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['idFacture']) ){
	    $rs2 = changeClientFacture( $_POST['idFacture'], $_POST['newClientId']);
	    echo $rs2;
	}
	else{
		echo 'Erreur';
	}
?>