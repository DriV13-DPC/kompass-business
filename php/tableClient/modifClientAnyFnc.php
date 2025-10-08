<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['id']) ){
	    $rs = modifClient( $_POST['nom'], $_POST['prenomModif'], $_POST['tel'], $_POST['ad'], $_POST['cp'],
	        $_POST['vi'], $_POST['mail'],  $_POST['id'],$_POST['segment'], $_POST['email_cc']);
	    echo $rs;
	}
	else{
		echo 'Erreur';
	}
?>