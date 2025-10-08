<?php 
require ('../../model/bdd.php');
 if ( !empty($_POST['designation']) ){
	 	if (!empty($_POST['tva'])){
			$tva = floatval($_POST['tva']);
		} else {
			$tva= 0;
		}
	    $rs2 = add_famille( $_POST['designation'], $tva);
	    echo $rs2;
	}
	else if ( !empty($_POST['designationFamille']) ){
		if (!empty($_POST['TVAFamille'])){
			$tva = floatval($_POST['TVAFamille']);
		} else {
			$tva = 0;
		}
	    $rs2 = add_famille( $_POST['designationFamille'], $tva);
	    echo $rs2;
	}
	else{
		echo 'Erreur';
	}
?>