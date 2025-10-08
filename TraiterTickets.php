<!DOCTYPE html>
<html lang="fr">
<?php $menustatus = 0 ?>
<?php
require('./view/header.php');
require_once('./config/conx.php');

$ticketId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($ticketId <= 0) {
    echo "ID de ticket invalide.";
    exit;
}

$bdd = conx_bdd();
$ticket = null;

$stmt = $bdd->prepare("SELECT * FROM tickets WHERE num_ticket = ?");
$stmt->execute([$ticketId]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    echo "Ticket non trouvé.";
    exit;
}

// Fetch client information
$client = null;
if ($ticket && $ticket['client_ID']) {
    $stmt = $bdd->prepare("SELECT * FROM clients WHERE numcli = ?");
    $stmt->execute([$ticket['client_ID']]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch declarant information
$declarant = null;
if ($ticket && $ticket['dec_ID']) {
    $stmt = $bdd->prepare("SELECT * FROM declarant WHERE dec_ID = ?");
    $stmt->execute([$ticket['dec_ID']]);
    $declarant = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<head>
    <meta charset="UTF-8">
    <title>Modifier Ticket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="styles.css">
    <?php include("menu.php"); ?>
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">Traiter Ticket</h1>
        <form action="updateTraiterTickets.php" method="POST" id="ticketForm">
            <input type="hidden" name="num_ticket" value="<?php echo $ticket['num_ticket']; ?>">
            <input type="hidden" name="status" id="status" value="">
            <div class="row">
                <fieldset class="col-sm border border-dark rounded">
                    <h4>Informations client & Déclarant</h4>
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="col-sm">
                                <div class="form-row">
                                    <div class="from-group col-md-7">
                                        <label for="telcli">N° Téléphone du client<span>*</span></label>
                                        <input name="telcli" id="telcli" value="<?php echo $client['tel'] ?? '' ?>" hidden />
                                        <input autocomplete="off" type="text" name="telcliSearch" id="telcliSearch" class="form-control cli" placeholder="0692123456" value="<?php echo $client['tel'] ?? '' ?>" required autofocus />
                                    </div>

                                    <!-- BOUTON MODAL NOUVEAU CLIENT -->
                                    <div class="form-group col-md-5">
                                        <label for="newcli">&nbsp;</label>
                                        <button type="button" class="btn btn-outline-danger btn-rounded btn-block" data-toggle="modal" data-target="#addClientModal">Nouveau Client</button>
                                    </div>
                                </div>

                                <!-- Modifier Info client btn -->
                                <div class="row justify-content-right">
                                    <div class="col-md-7"> </div>
                                    <button id="modifClientBtn" type="button" value="<?php echo $ticket['client_ID']; ?>" class="btn btn-outline-danger btn-rounded">Modifier info client</button>
                                </div>
                                <!-- Fin modif client btn -->

                                <div class="form-row">
                                    <div class="form-group col-md-7">
                                        <label for="numero_declarant">UTILISATEUR DÉCLARANT<span>*</span></label>
                                        <select name="numero_declarant" id="numero_declarant" class="form-control" required>
                                            <!-- Les options seront ajoutées dynamiquement par JavaScript -->
                                        </select>
                                        <input type="hidden" id="numero_declarant_id" name="numero_declarant_id" value="<?php echo $ticket['dec_ID']; ?>">
                                    </div>

                                    <!-- BOUTON MODAL NOUVELLE DÉCLARANT -->
                                    <div class="form-group col-md-5">
                                        <label for="newmach">&nbsp;</label>
                                        <button type="button" class="btn btn-outline-danger btn-rounded btn-block" data-toggle="modal" data-target="#addNewDeclarant">Nouveau déclarant</button>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <input hidden id="customerID" name="client_ID" value="<?php echo $ticket['client_ID']; ?>" />
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm">
                                <div class="mx-auto col-md-10 my-10">
                                    <label for="telcli">Récapitulatif client et Déclarant</label>

                                    <div class="row">
                                        <div class="group col-md-12" id="txtClient">
                                            <?php
                                            if ($client) {
                                                echo "<div class=\"container\"><div class=\"row\">
                                                        <strong>Client</strong> :
                                                        ";
                                                echo $client['nom'] . " " . $client['prenom'] . "</div>";
                                                echo "<div class=\"row\">
                                                        <strong>Adresse</strong> :
                                                        ";
                                                echo $client['adresse'] . "</div>";
                                                echo "<div class=\"row\">
                                                        <strong>Code Postal</strong> :
                                                        ";
                                                echo $client['cp'] . "</div>";
                                                echo "<div class=\"row\">
                                                        <strong>Ville</strong> :
                                                        ";
                                                echo $client['ville'] . "</div></div>";
                                            } else {
                                                echo "Aucun client trouvé.";
                                            }
                                            ?>
                                        </div>

                                        <div class="group col-md-12" id="txtMach">
                                            <?php
                                            if ($declarant) {
                                                echo " <strong> Déclarant </strong> : ";
                                                echo $declarant['nom_dec'] . " " . $declarant['prenom_dec'] . " " . $declarant['tel_dec'];
                                            } else {
                                                echo "Aucun déclarant trouvé.";
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description_panne">DESCRIPTION DE LA PANNE<span>*</span></label>
                        <textarea name="description_panne" id="description_panne" rows="5" cols="45" style="resize:none;" required maxlength="500" class="form-control"><?php echo htmlspecialchars($ticket['description_panne']); ?></textarea>
                        <span class="pull-right label label-default" id="count_message"></span>
                    </div>
                    <div class="form-group">
                        <label for="commentaire_tech">COMMENTAIRE DU TECHNICIEN<span>*</span></label>
                        <textarea name="commmentaire_tech" id="commmentaire_tech" rows="5" cols="45" style="resize:none;" required class="form-control"><?php echo htmlspecialchars($ticket['commentaire_tech']); ?></textarea>
                        <span class="pull-right label label-default" id="count_message"></span>
                    </div>

                    <div class="col-sm">
                        <div class="form-group">
                            <label for="facturation">Facturation ??</label>
                            <div class="btn-group btn-group-toggle mx-2" data-toggle="buttons">
                                <label class="btn btn-danger">
                                    <input type="radio" name="facturation" id="facturation" value="oui"> OUI
                                </label>
                                <label class="btn btn-danger active">
                                    <input type="radio" name="facturation" id="facturation" value="non" checked> NON
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="createur_ID">Ticket créé par :<span>*</span></label>
                            <select name="createur_ID" id="createur_ID" class="custom-select" required>
                                <option disabled value="" selected hidden>NOM Prénom</option>
                                <?php
                                $reponse = $bdd->query('SELECT * FROM vendeurs');
                                while ($donnees = $reponse->fetch()) {
                                    $selected = $donnees['code'] == $ticket['createur_ID'] ? 'selected' : '';
                                    echo '<option value="' . $donnees['code'] . '" ' . $selected . '>' . $donnees['nom'] . ' ' . $donnees['prenom'] . '</option>';
                                }
                                $reponse->closeCursor();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="assign_ID">Assigné le ticket à<span>*</span></label>
                            <select name="assign_ID" id="assign_ID" class="custom-select" required>
                                <option disabled value="" selected hidden>NOM Prénom</option>
                                <?php
                                $reponse = $bdd->query('SELECT * FROM vendeurs');
                                while ($donnees = $reponse->fetch()) {
                                    $selected = $donnees['code'] == $ticket['assign_ID'] ? 'selected' : '';
                                    echo '<option value="' . $donnees['code'] . '" ' . $selected . '>' . $donnees['nom'] . ' ' . $donnees['prenom'] . '</option>';
                                }
                                $reponse->closeCursor();
                                ?>
                            </select>
                        </div>
                    </div>
                </fieldset>
            </div>
            <div class="col-lg-3 mx-auto">
                <button class="btn btn-outline-success btn-rounded btn-block z-depth-0 my-4" type="button" onclick="setStatusAndSubmit('terminer')">Valider</button>
                <button class="btn btn-outline-primary btn-rounded btn-block z-depth-0 my-4" type="button" onclick="setStatusAndSubmit('en pause')">Enregistrer</button>
                <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4" type="button" onclick="setStatusAndSubmit('en attente')">Annuler</button>
            </div>
        </form>
    </div>

    <!-- MODALS -->
    <!-- MODAL NOUVEAU CLIENT -->
    <div class="container">
        <div class="modal fade" id="addClientModal" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <!-- CONTENU MODAL NOUVEAU CLIENT -->
                <div class="modal-content">
                    <form method='post' id='addClientForm'>
                        <input type='hidden' name='action' value='addclient' />
                        <div class="modal-header">
                            <h4 class="modal-title">Nouveau client</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <fieldset class="col-sm">
                                    <h5>Coordonnées du client</h5>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="nom">Nom<span>*</span></label>
                                            <input type="text" name="nom" id="nom" class="form-control " placeholder="Nom" required autofocus />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="prenom">Prénom<span>*</span></label>
                                            <input type="text" name="prenom" id="prenom" class="form-control " placeholder="Prénom" required />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tel">Téléphone<span>*</label>
                                        <input type="text" name="tel" id="tel" class="form-control" placeholder="0692123456" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="adresse">Adresse<span>*</label>
                                        <input type="text" name="adresse" id="adresse" class="form-control" placeholder="123 rue Juliette-Dodu" required />
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="cp">Code Postal<span>*</label>
                                            <input type="text" name="cp" id="cp" class="form-control" placeholder="97400" required />
                                        </div>
                                        <div class="form-group col-md-7">
                                            <label for="ville">Ville<span>*</span></label>
                                            <input type="text" name="ville" id="ville" class="form-control" placeholder="Saint-Denis" required />
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset class="col-sm">
                                    <h5>Informations complémentaires</h5>
                                    <div class="form-group">
                                        <label for="email">E-mail</label>
                                        <input type="text" name="email" id="email" class="form-control" placeholder="email@email.com" />
                                    </div>
                                    <input name="remise" hidden />
                                </fieldset>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 col-lg-3 mx-auto" type="submit">Valider</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!---------------FIN MODAL CLIENT--------------------->

    <!-- MODAL NOUVEAU DÉCLARANT -->
    <div class="container">
        <div class="modal fade" id="addNewDeclarant" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <form method='POST' id="ajoutDecForm">
                        <input type='hidden' name='action' value='addDeclarant' />
                        <div class="modal-header">
                            <h4 class="modal-title">Nouveau déclarant</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-row">
                                <fieldset class="col-sm border border-dark rounded">
                                    <div class="col-lg-11 mx-auto">
                                        <div class="form-group">
                                            <input type="hidden" name="telClientData" id="telClientData" value="-1" />
                                        </div>
                                        <div class="form-group">
                                            <input type="hidden" name="idClientData" id="idClientData" value="-1" />
                                        </div>
                                        <div class="form-group">
                                            <label for="label">Nom du déclarant<span>*</span></label>
                                            <input type="text" name="nom_dec" id="nom_dec" class="form-control" required autofocus />
                                        </div>
                                        <div class="form-group">
                                            <label for="prenom_dec">Prénom du déclarant<span>*</span></label>
                                            <input type="text" name="prenom_dec" id="prenom_dec" class="form-control" required />
                                        </div>
                                        <div class="form-group">
                                            <label for="tel_dec">Numéro de téléphone du déclarant<span>*</span></label>
                                            <input type="text" name="tel_dec" id="tel_dec" class="form-control" required />
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 col-lg-3 mx-auto" type="submit">Valider</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--------------FIN MODAL DÉCLARANT--------------->

    <!-- Modal de modification client -->
    <div class="modal " id="modalModifClient" tabindex="-1" role="dialog" aria-labelledby="modalModifClientLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
            <div class="modal-content dynamicModalModifClient">
            </div>
        </div>
    </div>
    <!-- Fin de modal de modification client -->

    <!-- Modal de confirmation de fermeture -->
    <div class="modal fade" id="confirmExitModal" tabindex="-1" role="dialog" aria-labelledby="confirmExitLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmExitLabel">Confirmation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous sauvegarder avant de quitter ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="saveChanges">Sauvegarder</button>
                    <button type="button" class="btn btn-secondary" id="discardChanges">Annuler</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="path/to/your/javascript/file.js"></script>

    <script>
        $(document).ready(function() {
            function showInfo(str, link, txt, id) {
                if (str == "") {
                    document.getElementById(txt).innerHTML = "";
                    return;
                }
                var xmlhttp;
                if (window.XMLHttpRequest) {
                    xmlhttp = new XMLHttpRequest();
                } else {
                    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
                }
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        if (document.getElementById(txt)) {
                            document.getElementById(txt).innerHTML = this.responseText;
                        } else {
                            console.error('Element with ID ' + txt + ' does not exist.');
                        }
                    }
                }
                xmlhttp.open("GET", link + "?q=" + str + "&id=" + id, true);
                xmlhttp.send();
            }

            function loadDeclarants(clientID) {
                $.ajax({
                    url: "modifDecSearch.php",
                    type: "GET",
                    data: {
                        clientID: clientID
                    },
                    success: function(data) {
                        var declarants = JSON.parse(data);
                        var declarantSelect = $('#numero_declarant');
                        declarantSelect.empty(); // Vider les options existantes
                        declarants.forEach(function(declarant) {
                            var option = $('<option>', {
                                value: declarant.id,
                                text: declarant.value
                            });
                            declarantSelect.append(option);
                        });
                        // Sélectionner le déclarant actuel s'il est défini
                        if (<?php echo json_encode($ticket['dec_ID']); ?>) {
                            declarantSelect.val(<?php echo json_encode($ticket['dec_ID']); ?>);
                        }
                    }
                });
            }

            $(".cli").autocomplete({
                source: "modifClientSearch.php",
                minLength: 1,
                select: function(event, ui) {
                    showInfo(ui.item.value, 'verifyclient.php', 'txtClient', ui.item.id);
                    showInfo(ui.item.value, 'recapcli.php', 'recapCli', ui.item.id);
                    document.getElementById('customerID').value = ui.item.id;
                    $('#modifClientBtn').val(ui.item.id);
                    $('#telcli').val(ui.item.value);
                    loadDeclarants(ui.item.id); // Charger les déclarants lorsque le client est sélectionné
                }
            });

            // Charger les déclarants pour le client actuel au chargement de la page
            if ($('#customerID').val()) {
                loadDeclarants($('#customerID').val());
            }

            // Pré-remplir le champ client avec le nom et prénom du client
            <?php if ($client) : ?>
                $('#telcliSearch').val('<?php echo $client["nom"] . " " . $client["prenom"]; ?>');
            <?php endif; ?>

            $('#addNewDeclarant').on('show.bs.modal', function(event) {
                var customerID = $('#customerID').val();
                if (customerID > 0) {
                    $('#idClientData').val(customerID);
                } else {
                    $('#idClientData').val('-1');
                }
            });

            $("#ajoutDecForm").validate({
                rules: {
                    nom_dec: "required",
                    prenom_dec: "required",
                    tel_dec: "required",
                },
                messages: {
                    nom_dec: "*",
                    prenom_dec: "*",
                    tel_dec: "*",
                },
                submitHandler: function(form) {
                    $.ajax({
                        url: 'php/ticket/ajoutDeclarant.php',
                        type: 'POST',
                        data: $(form).serialize(),
                        dataType: 'json',
                        success: function(response) {
                            if (response.error) {
                                console.log('Error:', response.error);
                                if (response.debug) {
                                    console.log('Debug Info:', response.debug);
                                }
                            } else {
                                showInfo(response.dec_ID, 'verifydec.php', 'txtMach');
                                $('#numero_declarant_id').val(response.dec_ID);
                                loadDeclarants($('#customerID').val()); // Recharger les déclarants après l'ajout
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log('AJAX Error:', status, error);
                            console.log('Response Text:', xhr.responseText);
                        },
                        complete: function() {
                            $('#addNewDeclarant').modal('toggle');
                            $('#nom_dec').val('');
                            $('#prenom_dec').val('');
                            $('#tel_dec').val('');
                        }
                    });
                }
            });

            $("#addClientForm").validate({
                rules: {
                    nom: "required",
                    prenom: "required",
                    tel: "required",
                    adresse: "required",
                    cp: "required",
                    ville: "required",
                },
                messages: {
                    nom: "*",
                    prenom: "*",
                    tel: "*",
                    adresse: "*",
                    cp: "*",
                    ville: "*",
                },
                submitHandler: function(form) {
                    $.ajax({
                        url: 'php/sav/addClient.php',
                        type: 'POST',
                        data: $(form).serialize(),
                        dataType: 'json',
                        success: function(code_html, statut) {
                            showInfo(code_html, 'verifyclient.php', 'txtClient', code_html);
                            showInfo(code_html, 'recapcli.php', 'recapCli', code_html);
                            $('#customerID').val(code_html);
                            $('#modifClientBtn').val(code_html);
                        },
                        error: function(resultat, statut, erreur) {
                            console.log('error');
                        },
                        complete: function(resultat, statut) {
                            $('#telcliSearch').val($('#tel').val());
                            $('#telcli').val($('#tel').val());
                            $('#addClientModal').modal('toggle');
                            $('#nom').val('');
                            $('#prenom').val('');
                            $('#tel').val('');
                            $('#adresse').val('');
                            $('#cp').val('');
                            $('#ville').val('');
                            $('#email').val('');
                        }
                    });
                }
            });

            // Auto-enregistrer après 20 minutes
            setTimeout(function() {
                setStatusAndSubmit('en pause');
            }, 20 * 60 * 1000); // 20 minutes

            // Intercepter les tentatives de fermeture de l'onglet
            window.addEventListener('beforeunload', function(e) {
                // Afficher le modal de confirmation
                $('#confirmExitModal').modal('show');

                // Prévenir la fermeture de l'onglet par défaut
                e.preventDefault();
                e.returnValue = '';

                // Gérer les boutons du modal
                $('#saveChanges').on('click', function() {
                    setStatusAndSubmit('en pause');
                });

                $('#discardChanges').on('click', function() {
                    $('#confirmExitModal').modal('hide');
                });
            });

        });

        function setStatusAndSubmit(status) {
            document.getElementById('status').value = status;
            document.getElementById('ticketForm').submit();
        }
    </script>
</body>

</html>