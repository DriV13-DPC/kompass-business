<?php
require('./config/conx.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $num_ticket = $_POST['num_ticket'];
    $client_ID = $_POST['client_ID'];
    $numero_declarant = $_POST['numero_declarant'];
    $description_panne = $_POST['description_panne'];
    $commentaire_tech = $_POST['commmentaire_tech'];
    $facturation = $_POST['facturation'];
    $createur_ID = $_POST['createur_ID'];
    $assign_ID = $_POST['assign_ID'];
    $status_panne = $_POST['status'];

    // Debugging output
    var_dump($_POST);

    $bdd = conx_bdd();

    // Enable PDO error reporting
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    try {
        $stmt = $bdd->prepare("UPDATE tickets SET client_ID = ?, dec_ID = ?, description_panne = ?, commentaire_tech = ?, facturation = ?, createur_ID = ?, assign_ID = ?, status_panne = ? WHERE num_ticket = ?");
        $stmt->execute([$client_ID, $numero_declarant, $description_panne, $commentaire_tech, $facturation, $createur_ID, $assign_ID, $status_panne, $num_ticket]);

        header('Location: tickets.php');
        exit;
    } catch (PDOException $e) {
        echo 'Error: ' . $e->getMessage();
    }
}
