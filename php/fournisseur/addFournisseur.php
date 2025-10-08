<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['tel']) ){
	    $rs = addFournisseur($_POST['societe'],$_POST['tel'],$_POST['adresse'],$_POST['cp'],$_POST['ville'],$_POST['email']);
	    echo $rs;
	}
	else{
		echo 'Erreur';
	}
?>