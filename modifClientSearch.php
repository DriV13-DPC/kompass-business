<?php
require_once('./config/conx.php');
$bdd = conx_bdd();

$term = $_GET['term'] ?? '';
$term = "%$term%";

$sql = "SELECT numcli AS id, CONCAT(nom, ' ', prenom) AS value FROM clients WHERE nom LIKE ? OR prenom LIKE ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$term, $term]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
