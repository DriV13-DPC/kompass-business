<!DOCTYPE html>
<!--
Script "Fiche de prise en charge"
-->

<?php $menustatus = 1; ?>
<html>
<?php
require('./view/header.php'); //génére header
if (isset($_GET['m'])) {
    $dec_ID = $_GET['m'];
}
if (isset($_POST['tel'])) {
    $currentPageTel = $_POST['tel'];
}

$currentPageIdClient = -1;

?>
<script type="text/javascript">
    var text_max = 500;

    function showInfo(str, link, txt, id) {
        if (str == "") {
            document.getElementById(txt).innerHTML = "";
            return;
        }
        var xmlhttp;
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else { // code for IE6, IE5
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

    $(document).ready(function() {
        if (document.getElementById('customerID').value > 0) {
            showInfo('AutoLoading', 'verifyclient.php', 'txtClient', document.getElementById('customerID').value);
            document.getElementById('idClientData').value = document.getElementById('customerID').value;
            document.getElementById('telClientData').value = document.getElementById('telcli').value;
        }

        $(".cli").autocomplete({
            source: "search.php",
            minLength: 1,
            select: function(event, ui) {
                showInfo(ui.item.value, 'verifyclient.php', 'txtClient', ui.item.id);
                showInfo(ui.item.value, 'recapcli.php', 'recapCli', ui.item.id);
                document.getElementById('customerID').value = ui.item.id;
                $('#modifClientBtn').val(ui.item.id);
                $('#telcli').val(ui.item.value);
            }
        });

        $(".mach").autocomplete({
            source: "searchdec.php",
            minLength: 1,
            select: function(event, ui) {
                $('#numero_declarant_id').val(ui.item.id);
                showInfo(ui.item.id, 'verifydec.php', 'txtMach', ui.item.id);
            }
        });

        // Initialisation du compteur de texte

        $('#count_message').html('0 / ' + text_max);

        // Fnc de mise a jour de la taille du text
        $("#description_panne").on("keyup", function() {
            var text_length = $('#description_panne').val().length;

            $('#count_message').html(text_length + ' / ' + text_max);
        });

        // Quand le modal pour ajouter un déclarant est affiché
        $('#addNewDeclarant').on('show.bs.modal', function(event) {
            var customerID = $('#customerID').val();
            if (customerID > 0) {
                $('#idClientData').val(customerID);
            } else {
                $('#idClientData').val('-1');
            }
        });

        // Autocomplete déclarant basé sur le client sélectionné
        $("#numero_declarant").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "searchdec.php",
                    dataType: "json",
                    data: {
                        term: request.term,
                        clientID: $('#customerID').val()
                    },
                    success: function(data) {
                        console.log('Autocomplete Data:', data);
                        response(data);
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        console.error('Response Text:', xhr.responseText);
                    }
                });
            },
            minLength: 1,
            select: function(event, ui) {
                // Passez l'ID du déclarant sélectionné à la fonction showInfo
                $('#numero_declarant_id').val(ui.item.id);
                showInfo(ui.item.id, 'verifydec.php', 'txtMach', ui.item.id);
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
                console.log('Form Data:', $(form).serialize());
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
                            console.log('Success:', response);
                            showInfo(response.dec_ID, 'verifydec.php', 'txtMach', response.dec_ID);
                            $('#dec_ID').val(response.dec_ID);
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
                    success: function(response) {
                        if (response.error) {
                            console.log('Error:', response.error);
                            if (response.debug) {
                                console.log('Debug Info:', response.debug);
                            }
                        } else {
                            console.log('Success:', response);
                            $('#customerID').val(response.client_ID);
                            showInfo(response.client_ID, 'verifyclient.php', 'txtClient', response.client_ID);
                            showInfo(response.client_ID, 'recapcli.php', 'recapCli', response.client_ID);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('AJAX Error:', status, error);
                        console.log('Response Text:', xhr.responseText);
                    },
                    complete: function() {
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
    });
</script>

<body>
    <?php include("menu.php"); ?>
    <div class="">
        <?php if (isset($msg)) echo $msg; ?>
        <br><br><br>
        <h3 class="mx-auto">Création de ticket</h3>
        <form method="post" action="newticket.php" autocomplete="off">
            <div class="row">
                <fieldset class="col-sm border border-dark rounded">
                    <h4>Informations client & Declarant</h4>
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="col-sm ">
                                <div class="form-row">
                                    <div class="from-group col-md-7">
                                        <label for="telcli">N° Téléphone du client<span>*</span></label>
                                        <input name="telcli" id="telcli" value="<?php echo isset($currentPageTel) ?  $currentPageTel : '' ?>" hidden />
                                        <input autocomplete="new-password" type="text" name="telcliSearch" id="telcliSearch" class="form-control cli" placeholder="0692123456" value="<?php echo isset($currentPageTel) ?  $currentPageTel : '' ?>" required autofocus />
                                    </div>

                                    <!--BOUTON MODAL NOUVEAU CLIENT -->
                                    <div class="form-group col-md-5">
                                        <label for="newcli">&nbsp;</label>
                                        <button type="button" class="btn btn-outline-danger btn-rounded btn-block" data-toggle="modal" data-target="#addClientModal">Nouveau Client</button>
                                    </div>
                                </div>

                                <!-- Modifier Info client btn -->
                                <div class="row justify-content-right">
                                    <div class="col-md-7"> </div>
                                    <button id="modifClientBtn" type="button" value="<?php echo $currentPageIdClient; ?>" class="btn btn-outline-danger btn-rounded">Modifier info client</button>
                                </div>
                                <!-- Fin modif client btn -->

                                <div class="form-row">
                                    <div class="form-group col-md-7">
                                        <label for="numero_declarant">UTILISATEUR DECLARANT<span>*</span></label>
                                        <input autocomplete="new-password" type="text" name="numero_declarant" id="numero_declarant" class="form-control mach" placeholder="2700" value="<?php echo isset($dec_ID) ? $dec_ID : '' ?>" autofocus />
                                        <input type="hidden" id="numero_declarant_id" name="numero_declarant_id" value="">
                                    </div>

                                    <!--BOUTON MODAL NOUVELLE Declarant-->
                                    <div class="form-group col-md-5">
                                        <label for="newmach">&nbsp;</label>
                                        <button type="button" class="btn btn-outline-danger btn-rounded btn-block" data-toggle="modal" data-target="#addNewDeclarant">Nouveau déclarant</button>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-9">
                                        <label for="mdpWindows">Mot de passe Windows<span>*</span></label>
                                        <input type="text" name="mdp_Windows" id="mdp_Windows" class="form-control">
                                    </div>
                                    <div class="form-group col-md-3 my-4">
                                        <div class="custom-control custom-checkbox mr-sm-2">
                                            <input type="checkbox" class="custom-control-input" name="mdpNULL" id="mdpNULL" onclick="disabler('mdpWindows')">
                                            <label class="custom-control-label" for="mdpNULL">Aucun</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input hidden id="customerID" name="clientID" value="<?php echo $currentPageIdClient; ?>" />
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm ">
                                <div class="mx-auto col-md-10 my-10">
                                    <label for="telcli">Récapitulatif client et Declarant</label>

                                    <div class="row">
                                        <div class="group col-md-12" id="txtClient">
                                            <?php
                                            if (isset($_POST['tel'])) {
                                                $q = ($_POST['tel']);
                                                if ($currentPageIdClient > 0) {
                                                    $sql = "SELECT * FROM clients WHERE numcli = '$currentPageIdClient'";
                                                } else {
                                                    $sql = "SELECT * FROM clients WHERE tel = '" . $q . "'";
                                                }

                                                $result = $bdd->query($sql);
                                                $row = $result->fetch();
                                                if ($row['tel'] == $q) {
                                                    echo "<div class=\"container\"><div class=\"row\">
                                                                <strong>Client</strong> :
                                                                ";
                                                    echo $row['nom'] . " " . $row['prenom'] . "</div>";
                                                    echo "<div class=\"row\">
                                                                <strong>Adresse</strong> :
                                                                ";
                                                    echo $row['adresse'] . "</div>";
                                                    echo "<div class=\"row\">
                                                                <strong>Code Postal</strong> :
                                                                ";
                                                    echo $row['cp'] . "</div>";
                                                    echo "<div class=\"row\">
                                                                <strong>Ville</strong> :
                                                                ";
                                                    echo $row['ville'] . "</div></div>";
                                                } else {
                                                    echo "Aucun client trouvé.";
                                                }
                                            } else {
                                                echo 'Aucune info disponible sur le client';
                                            }
                                            ?>
                                        </div>

                                        <div class="group col-md-12" id="txtMach">
                                            <?php
                                            if (isset($dec_ID)) {
                                                $sql = "SELECT * FROM declarant WHERE dec_ID = '" . $dec_ID . "'";
                                                $result = $bdd->query($sql);
                                                $row = $result->fetch();
                                                if ($row['dec_ID']) {
                                                    echo " <strong> Declarant </strong> : ";
                                                    echo $row['nom_dec'] . " " . $row['prenom_dec'] . " " . $row['tel_dec'];
                                                } else {
                                                    echo "Aucune Declarant trouvé.";
                                                }
                                            } else {
                                                echo 'Aucune info disponible sur la Declarant...';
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
                        <textarea name="description_panne" id="description_panne" rows="5" cols="45" style="resize:none;" required maxlength="500" class="form-control"></textarea>
                        <span class="pull-right label label-default" id="count_message"></span>
                    </div>

                    <div class="col-sm">
                        <div class="form-group">
                            <label for="blocage">BLOQUANT</label>
                            <div class="btn-group btn-group-toggle mx-2" data-toggle="buttons">
                                <label class="btn btn-danger">
                                    <input type="radio" name="blocage" id="oui" value="oui" autocomplete="off"> OUI
                                </label>
                                <label class="btn btn-danger">
                                    <input type="radio" name="blocage" id="non" value="non" autocomplete="off"> NON
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="urgence">URGENCE</label>
                            <div class="btn-group btn-group-toggle mx-2" data-toggle="buttons">
                                <label class="btn btn-danger">
                                    <input type="radio" name="urgence" id="urgence" value="EXTREME" autocomplete="off"> EXTREME
                                </label>
                                <label class="btn btn-primary">
                                    <input type="radio" name="urgence" id="urgence" value="NORMAL" autocomplete="off"> NORMAL
                                </label>
                                <label class="btn btn-success">
                                    <input type="radio" name="urgence" id="urgence" value="NON" autocomplete="off"> NON
                                </label>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-10">
                                <label for="accessoire">Accessoires</label>
                                <textarea disabled name="accessoire" id="accessoire" rows="2" cols="30" style="resize:none" class="form-control"></textarea>
                            </div>
                            <div class="form-group col-md-2 my-4">
                                <div class="custom-control custom-checkbox mr-sm-2">
                                    <input checked type="checkbox" class="custom-control-input" name="accessoireNULL" id="accessoireNULL" onclick="disabler('accessoire')">
                                    <label class="custom-control-label" for="accessoireNULL">Aucun</label>
                                </div>
                            </div>

                        </div>
                        <div class="form-group">
                            <div class="col-md-5">
                                <label for="secteur_panne">Secteur Panne</label>
                                <select class="form-control" name="secteur_panne" id="secteur_panne">
                                    <option value="Reseaux">Réseaux</option>
                                    <option value="Hardware">Hardware</option>
                                    <option value="Software">Software</option>
                                </select>
                                Ajouter un secteur panne
                            </div>
                            <div class="col-md-5">
                                <label for="perimetre">Périmettre de la panne</label>
                                <input type="text" name="perimetre_panne" id="perimetre_panne">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="codvend">Ticket créer par :<span>*</span></label>
                            <select name="createur_ID" id="createur_ID" class="custom-select" required>
                                <option disabled value="" selected hidden>NOM Prénom</option>
                                <?php
                                $reponse = $bdd->query('SELECT * FROM vendeurs');
                                while ($donnees = $reponse->fetch()) {
                                ?>
                                    <option value=<?php echo $donnees['code'] ?>>
                                        <?php echo $donnees['nom'];
                                        echo " ";
                                        echo $donnees['prenom']; ?></option>
                                <?php
                                }
                                $reponse->closeCursor();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="codvend">Assigné le ticket à<span>*</span></label>
                            <select name="assign_ID" id="assign_ID" class="custom-select" required>
                                <option disabled value="" selected hidden>NOM Prénom</option>
                                <?php
                                $reponse = $bdd->query('SELECT * FROM vendeurs');
                                while ($donnees = $reponse->fetch()) {
                                ?>
                                    <option value=<?php echo $donnees['code'] ?>>
                                        <?php echo $donnees['nom'];
                                        echo " ";
                                        echo $donnees['prenom']; ?></option>
                                <?php
                                }
                                $reponse->closeCursor();
                                ?>
                            </select>
                        </div>
                    </div>
                </fieldset>
            </div>
            <div class="col-lg-3 mx-auto">
                <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4" type="submit">Valider</button>
            </div>
        </form>
    </div>

    <!--
--  ZONE MODAL 
-->
    <!-- MODAL -->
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
                                <fieldset class="col-sm ">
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
                                        <label for="tel">Téléphone<span>*</span></label>
                                        <input type="text" name="tel" id="tel" class="form-control" placeholder="0692123456" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="adresse">Adresse<span>*</span></label>
                                        <input type="text" name="adresse" id="adresse" class="form-control" placeholder="123 rue Juliette-Dodu" required />
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="cp">Code Postal<span>*</span></label>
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
                        <div class="modal-footer ">
                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 col-lg-3 mx-auto" type="submit">Valider</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!---------------FIN MODAL CLIENT--------------------->

    <!-- MODAL NEW Declarant -->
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
                        <div class="modal-footer ">
                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 col-lg-3 mx-auto" type="submit">Valider</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--------------FIN MODAL Declarant--------------->

    <!-- Modal de modification client -->
    <div class="modal " id="modalModifClient" tabindex="-1" role="dialog" aria-labelledby="modalModifClientLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
            <div class="modal-content dynamicModalModifClient">
            </div>
        </div>
    </div>
    <!-- Fin de modal de modification client -->
</body>

</html>