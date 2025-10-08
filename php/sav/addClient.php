<?php
require('../../model/bdd.php');
header('Content-Type: application/json');

if (!empty($_POST['tel']) && !empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['adresse']) && !empty($_POST['cp'])) {
	$rs = add_client(
		$_POST['tel'],
		$_POST['nom'],
		$_POST['prenom'],
		$_POST['adresse'],
		$_POST['cp'],
		isset($_POST['ville']) ? $_POST['ville'] : null,
		isset($_POST['email']) ? $_POST['email'] : null,
		'', // Assuming you have some logic to handle the remise field
		isset($_POST['segment']) ?  $_POST['segment'] : null// Assuming you have some logic to handle the segment field
	);

	if ($rs) {
		echo json_encode(['client_ID' => $rs]);
	} else {
		echo json_encode(['error' => 'Erreur lors de l\'insertion du client']);
	}
} else {
	echo json_encode(['error' => 'Données manquantes']);
}
