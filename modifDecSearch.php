<?php
require_once('./config/conx.php');
$bdd = conx_bdd();

$clientID = $_GET['clientID'] ?? 0;

$sql = "SELECT dec_ID AS id, CONCAT(nom_dec, ' ', prenom_dec) AS value 
        FROM declarant 
        WHERE client_ID = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$clientID]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
