<?php
require('../../model/bdd.php');
header('Content-Type: application/json');

// Afficher les erreurs PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Utiliser le buffering de sortie pour capturer toute sortie indésirable
ob_start();

$response = [];

try {
    if (!empty($_POST['tel_dec'])) {
        $rs = ajout_declarant(
            $_POST['nom_dec'],
            $_POST['prenom_dec'],
            $_POST['tel_dec'],
            $_POST['telClientData'],
            $_POST['idClientData']
        );
        if ($rs) {
            $response = $rs;
        } else {
            $response = ['error' => 'Erreur lors de l\'insertion du déclarant'];
        }
    } else {
        $response = ['error' => 'Données manquantes'];
    }
} catch (Exception $e) {
    $response = ['error' => 'Exception: ' . $e->getMessage()];
}

// Vérifiez les sorties indésirables
$output = ob_get_clean();
if (!empty($output)) {
    error_log("Output Buffer: " . $output);
    $response['debug'] = $output;
}

echo json_encode($response);
