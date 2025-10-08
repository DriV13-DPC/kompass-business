<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['devisId']) ){
	    $rs2 = addAccompte( $_POST['devisId'], $_POST['accompte'], $_POST['methode']);
	    echo $rs2;
	}
	else{
		echo 'Erreur';
	}
?>