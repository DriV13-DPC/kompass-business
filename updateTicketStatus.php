<?php
require_once('./config/conx.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ticketId = $_POST['id'];
    $newStatus = $_POST['status'];
    $commentaire = $_POST['commentaire'] ?? '';

    $bdd = conx_bdd();

    if ($newStatus == 'en cours') {
        $sql = "UPDATE tickets SET status_panne = :status, date_debut_traitement = NOW() WHERE num_ticket = :ticketId";
    } else {
        $sql = "UPDATE tickets SET status_panne = :status WHERE num_ticket = :ticketId";
    }

    $stmt = $bdd->prepare($sql);
    $stmt->bindParam(':status', $newStatus);
    $stmt->bindParam(':ticketId', $ticketId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Échec de la mise à jour du statut']);
    }
}
?>
