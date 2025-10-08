<!DOCTYPE html>
<html lang="fr">
<?php $menustatus = 0 ?>
<?php
require_once('./view/header.php'); // génère header

// Récupérer l'ID du ticket depuis l'URL
$ticketId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Connectez-vous à la base de données et récupérez les détails du ticket
require_once('./config/conx.php'); // Remplacez par votre fichier de connexion à la base de données
$bdd = conx_bdd();
$ticket = null;

if ($ticketId > 0) {
    $stmt = $bdd->prepare("SELECT t.*, c.nom AS client_nom, c.prenom AS client_prenom, d.nom_dec, d.prenom_dec
                           FROM tickets t
                           LEFT JOIN clients c ON t.client_ID = c.numcli
                           LEFT JOIN declarant d ON t.dec_ID = d.dec_ID
                           WHERE t.num_ticket = ?");
    $stmt->execute([$ticketId]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<head>
    <meta charset="UTF-8">
    <title>Détails du Ticket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="styles.css">
    <?php include("menu.php"); ?>
</head>

<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="my-0">Détails du Ticket</h2>
            </div>
            <div class="card-body">
                <?php if ($ticket) : ?>
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th scope="row">Numéro du Ticket</th>
                                <td>TCT<?php echo htmlspecialchars($ticket['num_ticket']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Status</th>
                                <td><?php echo htmlspecialchars($ticket['status_panne']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">URGENCE</th>
                                <td><?php echo htmlspecialchars($ticket['urgence']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Client</th>
                                <td><?php echo htmlspecialchars($ticket['client_nom']) . ' ' . htmlspecialchars($ticket['client_prenom']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Déclarant</th>
                                <td><?php echo htmlspecialchars($ticket['nom_dec']) . ' ' . htmlspecialchars($ticket['prenom_dec']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Mot de passe Windows</th>
                                <td><?php echo htmlspecialchars($ticket['mdp_windows']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Blocage</th>
                                <td><?php echo htmlspecialchars($ticket['blocage']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Secteur</th>
                                <td><?php echo htmlspecialchars($ticket['secteur_panne']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Périmètre</th>
                                <td><?php echo htmlspecialchars($ticket['perimetre_panne']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Description</th>
                                <td><?php echo htmlspecialchars($ticket['description_panne']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Commentaire</th>
                                <td><?php echo htmlspecialchars($ticket['commentaire_tech']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p class="text-danger">Ticket non trouvé.</p>
                <?php endif; ?>
                <a class="btn btn-primary mt-3" href="tickets.php">Retour à la liste des tickets</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>