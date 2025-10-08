<?php
$active_site = "kompass-business";

switch ($active_site) {
	case 'saint-denis':
		// ############################# Saint-Denis ######################################
		function conx_bdd(){
			try{
		  		$bdd = new PDO('mysql:host=localhost;dbname=depannpc;charset=utf8', 'root', '');
		  		// $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			}
			catch(Exception $e) {
		  		die('Erreur : '.$e->getMessage());
			}

			return $bdd;
		}
	break;

	case 'saint-pierre':
		// ############################# Saint-Pierre ######################################
		function conx_bdd(){
			try{
		  		$bdd = new PDO('mysql:host=localhost;dbname=kompass_stpierre;charset=utf8', 'root', '');
		  		// $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			}
			catch(Exception $e) {
		  		die('Erreur : '.$e->getMessage());
			}

			return $bdd;
		}
	break;

	case 'kompass-business':
		// ############################# Kompass-Business ######################################
		function conx_bdd(){
			try{
		  		$bdd = new PDO('mysql:host=localhost;dbname=kompass_business;charset=utf8', 'root', '');
		  		// $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			}
			catch(Exception $e) {
		  		die('Erreur : '.$e->getMessage());
			}

			return $bdd;
		}
	break;
}


