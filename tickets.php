<!DOCTYPE html>
<html lang="fr">
<?php $menustatus = 0 ?>
<?php
require('./view/header.php'); // génère header
require_once('./config/conx.php'); // Assurez-vous d'avoir la connexion à la base de données

$bdd = conx_bdd();
?>

<head>
    <meta charset="UTF-8">
    <title>Liste des Tickets</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <?php include("menu.php"); ?>
</head>

<body>
    <div class="container-fluid">
        <h1 class="my-4 text-center text-success">Liste des Tickets</h1>
        <div class="d-flex justify-content-end mb-4">
            <a class="btn btn-success" href="ticketForm.php">Ajouter un nouveau ticket</a>
        </div>

        <!-- Formulaire de filtre -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="filterStatus">Filtrer par statut :</label>
                    <select class="form-control" id="filterStatus">
                        <option value="all">Tous</option>
                        <option value="en attente">En attente</option>
                        <option value="en cours">En cours</option>
                        <option value="en pause">En pause</option>
                        <option value="terminer">Terminé</option>
                        <option value="cloturer">Clôturer</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="filterUrgence">Filtrer par urgence :</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="filterUrgenceExtreme" name="filterUrgence" value="EXTREME">
                        <label class="form-check-label" for="filterUrgenceExtreme">Extrême</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="filterUrgenceNormal" name="filterUrgence" value="NORMAL">
                        <label class="form-check-label" for="filterUrgenceNormal">Normal</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="filterUrgenceNon" name="filterUrgence" value="NON">
                        <label class="form-check-label" for="filterUrgenceNon">Non</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Numéro du Ticket</th>
                        <th>Status</th>
                        <th>URGENCE</th>
                        <th>Client</th>
                        <th>Déclarant</th>
                        <th>Mot de passe Windows</th>
                        <th>Blocage</th>
                        <th>Secteur</th>
                        <th>Périmètre</th>
                        <th class="col-description">Description</th>
                        <th>Créé par</th>
                        <th>Assigné à</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="ticketTableBody">
                    <!-- Les lignes des tickets seront insérées ici par JavaScript -->
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="commentModal" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commentModalLabel">Ajouter un commentaire</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <textarea id="commentaire" class="form-control"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="saveComment">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function() {
            function renderTickets(tickets) {
                const selectedStatus = $('#filterStatus').val();
                const selectedUrgences = $('[name="filterUrgence"]:checked').map(function() {
                    return this.value;
                }).get();

                let rows = '';
                tickets.forEach(ticket => {
                    if ((ticket.status_panne === 'terminer' || ticket.status_panne === 'cloturer') && selectedStatus !== ticket.status_panne) return; // Ne pas afficher les tickets terminés et clôturés par défaut

                    let classe = 'ticket';
                    if (ticket.status_panne === 'en attente') {
                        if (ticket.urgence === 'EXTREME') {
                            classe += ' extreme-en-attente';
                        } else if (ticket.urgence === 'NORMAL') {
                            classe += ' normal-en-attente';
                        } else if (ticket.urgence === 'NON') {
                            classe += ' non-en-attente';
                        }
                    } else if (ticket.status_panne === 'en cours') {
                        classe += ' en-cours';
                    } else if (ticket.status_panne === 'en pause') {
                        if (ticket.urgence === 'EXTREME') {
                            classe += ' extreme-en-attente';
                        } else if (ticket.urgence === 'NORMAL') {
                            classe += ' normal-en-attente';
                        } else if (ticket.urgence === 'NON') {
                            classe += ' non-en-attente';
                        }
                    } else if (ticket.status_panne === 'terminer') {
                        classe += ' termine';
                    }
                    const clientNom = ticket.client_nom || '';
                    const clientPrenom = ticket.client_prenom || '';
                    const nomDec = ticket.nom_dec || '';
                    const tel_dec = ticket.tel_dec || '';
                    const prenomDec = ticket.prenom_dec || '';
                    const urgence = ticket.urgence || '';
                    const mdpWindows = ticket.mdp_windows || '';
                    const blocage = ticket.blocage || '';
                    const secteurPanne = ticket.secteur_panne || '';
                    const perimetrePanne = ticket.perimetre_panne || '';
                    const descriptionPanne = ticket.description_panne || '';
                    const createur = (ticket.createur_nom ? ticket.createur_nom + ' ' + ticket.createur_prenom : '');
                    const assigne = (ticket.assign_nom ? ticket.assign_nom + ' ' + ticket.assign_prenom : '');

                    // Calcul de la différence en minutes et mise à jour du statut si nécessaire
                    if (ticket.status_panne === 'en cours') {
                        const debutTraitement = new Date(ticket.date_debut_traitement);
                        const maintenant = new Date();
                        const differenceEnMinutes = Math.floor((maintenant - debutTraitement) / (1000 * 60));
                        if (differenceEnMinutes >= 10) {
                            updateTicketStatus(ticket.num_ticket, 'en pause');
                            ticket.status_panne = 'en pause';
                           // location.replace(location.href); // Mettre à jour localement pour éviter le clignotement
                        }
                    }

                    let actionButton = '';
                    if (ticket.status_panne === 'en cours') {
                        actionButton = `<a class="dropdown-item pause-ticket" hidden href="#" data-id="${ticket.num_ticket}">Pause</a>`;
                    } else if (ticket.status_panne === 'en pause') {
                        actionButton = `<a class="dropdown-item reprendre-ticket" href="#" data-id="${ticket.num_ticket}">Reprendre</a>`;
                    } else if (ticket.status_panne !== 'terminer') {
                        actionButton = `<a class="dropdown-item traiter-ticket" href="#" data-id="${ticket.num_ticket}">Traiter</a>`;
                    }

                    rows += `
                        <tr class="${classe}" data-id="${ticket.num_ticket}">
                            <td data-label="Numéro du Ticket"><b>TCT${ticket.num_ticket}</b>
                            <span class="badge badge-danger">${ticket.date_creation}</span>
                            </td>
                            <td data-label="Status">${ticket.status_panne}</td>
                            <td data-label="URGENCE">${ticket.urgence}</td>
                            <td data-label="Client">${clientNom} ${clientPrenom}</td>
                            <td data-label="Déclarant">${nomDec} ${prenomDec}</br> ${tel_dec}</td>
                            <td data-label="Mot de passe Windows">${mdpWindows}</td>
                            <td data-label="Blocage">${blocage}</td>
                            <td data-label="Secteur">${secteurPanne}</td>
                            <td data-label="Périmètre">${perimetrePanne}</td>
                            <td data-label="Description" class="col-description">${descriptionPanne}</td>
                            <td data-label="Créé par">${createur}</td>
                            <td data-label="Assigné à">${assigne}</td>
                            <td data-label="Actions" class="table-actions">
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Actions
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        ${actionButton}
                                        <a class="dropdown-item" href="modifier.php?id=${ticket.num_ticket}">Modifier</a>
                                        <a class="dropdown-item" href="details.php?id=${ticket.num_ticket}">Détails</a>
                                        <a class="dropdown-item" href="mail.php?id=${ticket.num_ticket}">Mail</a>
                                        <a class="dropdown-item cloturer-ticket" href="#" data-id="${ticket.num_ticket}">Clôturer</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    `;
                });
                $('#ticketTableBody').html(rows);

                $('.traiter-ticket').click(function(e) {
                    e.preventDefault();
                    const ticketId = $(this).data('id');
                    updateStatusAndRedirect(ticketId, 'en cours', 'TraiterTickets.php?id=' + ticketId);
                });

                $('.reprendre-ticket').click(function(e) {
                    e.preventDefault();
                    const ticketId = $(this).data('id');
                    updateStatusAndRedirect(ticketId, 'en cours', 'TraiterTickets.php?id=' + ticketId);
                });

                $('.cloturer-ticket').click(function(e) {
                    e.preventDefault();
                    const ticketId = $(this).data('id');
                    showPopup(ticketId, 'cloturer');
                });
            }

            function updateTicketStatus(ticketId, newStatus, commentaire = '') {
                $.ajax({
                    url: 'updateTicketStatus.php',
                    type: 'POST',
                    data: {
                        id: ticketId,
                        status: newStatus,
                        commentaire: commentaire
                    },
                    success: function(response) {
                        $.getJSON('getTicket.php', function(data) {
                            renderTickets(data);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(`Failed to update ticket ${ticketId}: ${error}`);
                    }
                });
            }

            function updateStatusAndRedirect(ticketId, newStatus, redirectUrl) {
                $.ajax({
                    url: 'updateTicketStatus.php',
                    type: 'POST',
                    data: {
                        id: ticketId,
                        status: newStatus
                    },
                    success: function(response) {
                        window.location.href = redirectUrl;
                    },
                    error: function(xhr, status, error) {
                        console.error(`Failed to update ticket ${ticketId}: ${error}`);
                    }
                });
            }

            function showPopup(ticketId, action) {
                $('#commentModal').modal('show');
                $('#saveComment').off('click').on('click', function() {
                    const commentaire = $('#commentaire').val();
                    updateTicketStatus(ticketId, 'cloturer', commentaire);
                    $('#commentModal').modal('hide');
                });
            }

            $.getJSON('getTicket.php', function(data) {
                if (data.error) {
                    console.error('Erreur:', data.error);
                } else if (data.message) {
                    console.warn('Message:', data.message);
                } else {
                    renderTickets(data);
                }
            });

            $('#filterStatus, [name="filterUrgence"]').change(function() {
                const selectedStatus = $('#filterStatus').val();
                const selectedUrgences = $('[name="filterUrgence"]:checked').map(function() {
                    return this.value;
                }).get();

                $.getJSON('getTicket.php', function(data) {
                    let filteredTickets = data;

                    if (selectedStatus !== 'all') {
                        filteredTickets = filteredTickets.filter(ticket => ticket.status_panne === selectedStatus);
                    }

                    if (selectedUrgences.length > 0) {
                        filteredTickets = filteredTickets.filter(ticket => selectedUrgences.includes(ticket.urgence));
                    }

                    renderTickets(filteredTickets);
                });
            });
            $('.table-actions .dropdown-toggle').hover(function() {
    var dropdownMenu = $(this).next('.dropdown-menu');
    dropdownMenu.stop(true, true).delay(200).fadeIn(200);
}, function() {
    var dropdownMenu = $(this).next('.dropdown-menu');
    dropdownMenu.stop(true, true).delay(200).fadeOut(200);
});

        });
        
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
