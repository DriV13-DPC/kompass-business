<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['label']) ){
	    $rs = add_mach( $_POST['label'],    $_POST['marque'],   $_POST['couleur'] , $_POST['telClientData'] , $_POST['idClientData']);
	    echo $rs['machID'];
	}
	else{
		echo 'Erreur';
	}
?>