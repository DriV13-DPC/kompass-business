<?php
require_once('./config/conx.php');
$bdd = conx_bdd();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des valeurs du formulaire
    $client_ID = $_POST['clientID']; // ID du client sélectionné après autocomplétion
    $declarant_ID = $_POST['numero_declarant_id']; // ID du déclarant sélectionné après autocomplétion
    $createur_ID = $_POST['createur_ID']; // ID du créateur sélectionné dans le formulaire
    $assign_ID = $_POST['assign_ID']; // ID de l'assigné sélectionné dans le formulaire
    $mdp_Windows = isset($_POST['mdp_Windows']) ? $_POST['mdp_Windows'] : NULL; // Mot de passe Windows
    $description_panne = $_POST['description_panne']; // Description de la panne
    $blocage = $_POST['blocage']; // Statut de blocage
    $urgence = $_POST['urgence']; // Niveau d'urgence
    $accessoire = isset($_POST['accessoire']) ? $_POST['accessoire'] : NULL; // Accessoires (peut être NULL)
    $secteur_panne = $_POST['secteur_panne']; // Secteur de la panne
    $perimetre_panne = $_POST['perimetre_panne']; // Périmètre de la panne

    // Valeurs par défaut
    $status_panne = "en attente"; // Statut par défaut
    $date_creation = date('Y-m-d'); // Date de création du ticket (au format YYYY-MM-DD)

    // Préparation de la requête d'insertion
    $sql = "INSERT INTO tickets (client_ID, dec_ID, createur_ID, assign_ID, mdp_windows, description_panne, blocage, urgence, accessoire, secteur_panne, perimetre_panne, status_panne, date_creation) 
            VALUES (:client_ID, :dec_ID, :createur_ID, :assign_ID, :mdp_Windows, :description_panne, :blocage, :urgence, :accessoire, :secteur_panne, :perimetre_panne, :status_panne, :date_creation)";

    $stmt = $bdd->prepare($sql);

    // Liaison des paramètres
    $stmt->bindParam(':client_ID', $client_ID, PDO::PARAM_INT);
    $stmt->bindParam(':dec_ID', $declarant_ID, PDO::PARAM_INT);
    $stmt->bindParam(':createur_ID', $createur_ID, PDO::PARAM_INT);
    $stmt->bindParam(':assign_ID', $assign_ID, PDO::PARAM_INT);
    $stmt->bindParam(':mdp_Windows', $mdp_Windows, PDO::PARAM_STR);
    $stmt->bindParam(':description_panne', $description_panne, PDO::PARAM_STR);
    $stmt->bindParam(':blocage', $blocage, PDO::PARAM_STR);
    $stmt->bindParam(':urgence', $urgence, PDO::PARAM_STR);
    $stmt->bindParam(':accessoire', $accessoire, PDO::PARAM_STR);
    $stmt->bindParam(':secteur_panne', $secteur_panne, PDO::PARAM_STR);
    $stmt->bindParam(':perimetre_panne', $perimetre_panne, PDO::PARAM_STR);
    $stmt->bindParam(':status_panne', $status_panne, PDO::PARAM_STR);
    $stmt->bindParam(':date_creation', $date_creation, PDO::PARAM_STR);

    // Exécution de la requête
    if ($stmt->execute()) {
        header("Location: tickets.php");
    } else {
        // Récupération des informations d'erreur
        $errorInfo = $stmt->errorInfo();
        echo "Erreur lors de l'ajout du ticket: " . $errorInfo[2];
    }
}
