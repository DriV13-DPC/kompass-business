<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['designation']) &&  !empty($_POST['famille'])  &&  !empty($_POST['type']) && !empty($_POST['prixHT']) &&  !empty($_POST['margePourcent']) &&  !empty($_POST['margeNum']) &&  !empty($_POST['prixTTC']) ){
	    $rs2 = add_article( $_POST['famille'], $_POST['designation'], $_POST['quantite'], $_POST['type'], $_POST['prixAchat'],
	        $_POST['prixHT'], $_POST['margePourcent'], $_POST['margeNum'], $_POST['TVA'], $_POST['prixTTC']);
	    echo $rs2;
	}
	else{
		echo 'Erreur';
	}
?>