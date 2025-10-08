<?php 
require ('../../model/bdd.php');
 if ( isset($_POST['id']) ){
	    $rs2 = completeArticle($_POST['id'],$_POST['designation'],$_POST['famille'],$_POST['prixAchat'],$_POST['prixHT'],$_POST['margePourcent'],$_POST['margeNum'],$_POST['TVA'],$_POST['prixTTC'],$_POST['quantite'], $_POST['type']);
	    echo $rs2;
	}
	else{
		echo 'Erreur';
	}
?>