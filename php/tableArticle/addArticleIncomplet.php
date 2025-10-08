<?php 
require ('../../model/bdd.php');
 if ( isset($_POST['designation']) ){
	    $rs2 = add_articleIncomplet( $_POST['famille'], $_POST['designation'], $_POST['type']);
	    echo $rs2;
	}
	else{
		echo 'Erreur';
	}
?>