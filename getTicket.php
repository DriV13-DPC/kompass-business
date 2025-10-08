<?php
require_once('./config/conx.php');
$bdd = conx_bdd();

$sql = "SELECT t.*, c.nom AS client_nom, c.prenom AS client_prenom, d.nom_dec, d.prenom_dec,d.tel_dec AS tel_dec, v.nom AS createur_nom, v.prenom AS createur_prenom, a.nom AS assign_nom, a.prenom AS assign_prenom
        FROM tickets t
        LEFT JOIN clients c ON t.client_ID = c.numcli
        LEFT JOIN declarant d ON t.dec_ID = d.dec_ID
        LEFT JOIN vendeurs v ON t.createur_ID = v.code
        LEFT JOIN vendeurs a ON t.assign_ID = a.code
        ORDER BY t.num_ticket DESC";  // Ajoutez cette ligne pour trier par numéro de ticket décroissant

$stmt = $bdd->prepare($sql);
$stmt->execute();
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($tickets);
