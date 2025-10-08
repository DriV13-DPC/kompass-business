<?php
require('model/bdd.php');

if (isset($_GET['term']) && isset($_GET['clientID'])) {
    $term = $_GET['term'];
    $clientID = $_GET['clientID'];

    $query = $bdd->prepare("SELECT * FROM declarant WHERE (nom_dec LIKE :term OR prenom_dec LIKE :term) AND client_ID = :clientID");
    $query->execute([
        ':term' => '%' . $term . '%',
        ':clientID' => $clientID
    ]);
    $results = $query->fetchAll(PDO::FETCH_ASSOC);

    $response = [];
    foreach ($results as $row) {
        $response[] = [
            'id' => $row['dec_ID'],
            'value' => $row['nom_dec'] . ' ' . $row['prenom_dec'] . ' ' . $row['tel_dec']
        ];
    }

    echo json_encode($response);
} else {
    echo json_encode([]);
}
