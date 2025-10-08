<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['id']) ){
	    $rs = modifFournisseur( $_POST['id'], $_POST['societe'],$_POST['tel'],$_POST['adresse'],$_POST['cp'],$_POST['ville'],$_POST['email']);
	    echo $rs;
	}
	else{
		echo 'Erreur';
	}
?>