<?php
require('./config/conx.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $num_ticket = $_POST['num_ticket'];
    $client_ID = $_POST['client_ID'];
    $numero_declarant = $_POST['numero_declarant'];
    $mdp_windows = $_POST['mdp_windows'];
    $description_panne = $_POST['description_panne'];
    $blocage = $_POST['blocage'];
    $urgence = $_POST['urgence'];
    $accessoire = $_POST['accessoire'];
    $secteur_panne = $_POST['secteur_panne'];
    $perimetre_panne = $_POST['perimetre_panne'];
    $createur_ID = $_POST['createur_ID'];
    $assign_ID = $_POST['assign_ID'];

    $bdd = conx_bdd();

    $stmt = $bdd->prepare("UPDATE tickets SET client_ID = ?, dec_ID = ?, mdp_windows = ?, description_panne = ?, blocage = ?, urgence = ?, accessoire = ?, secteur_panne = ?, perimetre_panne = ?, createur_ID = ?, assign_ID = ? WHERE num_ticket = ?");
    $stmt->execute([$client_ID, $numero_declarant, $mdp_windows, $description_panne, $blocage, $urgence, $accessoire, $secteur_panne, $perimetre_panne, $createur_ID, $assign_ID, $num_ticket]);

    header('Location: tickets.php');
    exit;
}
