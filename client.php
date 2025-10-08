<!DOCTYPE html>
<!--
Script "Fiche client"
-->

<?php $menustatus = 3; 

?>
<html>


    <?php require ('./view/header.php');

    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {
            case 'addclient': 
                if ( !empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['tel']) && 
                    !empty($_POST['adresse']) && !empty($_POST['cp']) &&  !empty($_POST['ville']) 
                   ) 
                {
                    $rs = add_client( $_POST['tel'], $_POST['nom'], $_POST['prenom'], $_POST['adresse'], $_POST['cp'],
                                    isset( $_POST['ville'] ) ?   $_POST['ville'] : null , 
                                    isset( $_POST['email'] ) ?   $_POST['email'] : null   ,
                                    isset( $_POST['remise'] ) ?   $_POST['remise'] : null  ,
                                    isset( $_POST['segment'] ) ?   $_POST['segment'] : null,
                                    isset( $_POST['email_cc'] ) ?   $_POST['email_cc'] : null  );
                    
                    if ($rs != false){
                        //pas d'erreur
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>Ajout réussi !</strong> Le client a bien été ajouté au registre.
                                    </div>';
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> Le client n\'a pas été ajouté, vérifier le formulaire.
                                </div>';
                    }
                }
                break; 
                
            case 'deleteclient' : 
                if (isset( $_POST['idclient'] ) ){
                    $sql = 'delete from clients where numcli=:numcli';
                    $stmt = $bdd->prepare($sql);
                    $rs = $stmt->execute(array( ':numcli' => $_POST['idclient'] ) );
                }
                break ; 
            default  : 
                $msg = ' <div class="alert alert-danger alert-dismissible">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>Erreur !</strong> Aucune action spécifiée
                </div>';

        }

    }

    ?>


<script type="text/javascript">

// Récupération des inormation clients, chargé dans la variable dataSet

$(document).ready(function(){
    var dataSet = $.parseJSON($.ajax({
        url:  'php/tableClient/allClientReq.php',
        dataType: "json", 
        async: false
    }).responseText);


// Generation de la DataTable qui contient les informations clients et les boutons

$(document).ready(function() {
    $('#newTableClient').DataTable( {
        data: dataSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        columns: [
            { title: "numcli " },
            { title: "tel" },
            { title: "nom" },
            { title: "prenom" },
            { title: "adresse", visible: false, "searchable": false },
            { title: "cp", visible: false, "searchable": false  },
            { title: "vile", visible: false, "searchable": false  },
            { title: "email" },
            { title: "remise", visible: false, "searchable": false },
            { title: "segment" },
            {
                title: 'Solde',
                data: 'montant',
                "render" : function (data,type,row){
                    if (data == null){
                        return '0 €';
                    }
                    return parseFloat(data).toFixed(2)+' €';
                }
            },
            {
                // data prend la valeur de l'id du client pour les 3 boutons
                'data': "numcli", 
                "searchable": false,
                 'render': function (data, type, row) {
                               return '<button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:115px;">Menu</button><div class="dropdown-menu dropdown-menu-right"><a  class="btn dropdown-item" href="clientInfo.php?id='+data+'" >Détails</a><button type="button" class="modifBtn btn dropdown-item" value="'+ data +'">Modifier</button><button type="button" class="supprBtn btn dropdown-item" value="'+ data +'">Supprimer</button></div>'
                           }
            }
        ]});
    });
});

// Generation dynamique du modal de suppression lors d'un click bouton

$(document).on('click', '.supprBtn', function(){
    $('.modal-dialog').load('php/tableClient/supprClientModal.php?id='+$(this).attr('value'),function(){
        $('#supprModal').modal({show:true});
    });
});

// Generation dynamique du modal de modification lors d'un click bouton

$(document).on('click', '.modifBtn', function(){
    $('.modal-content').load('php/tableClient/modifClientModal.php?id='+$(this).attr('value'),function(){
        $('#modalModification').modal({show:true});
    });
});

</script>

    <body>
        <script>
            function modifyClient(ref, txt) { //ouvre les derniers enregistrements clients
                ref = ref.toString();
                if (ref == "") {
                    document.getElementById(txt + "" + ref).innerHTML = "";
                    return;
                }
                if (window.XMLHttpRequest) {
                    // code for IE7+, Firefox, Chrome, Opera, Safari
                    xmlhttp = new XMLHttpRequest();
                } else { // code for IE6, IE5
                    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
                }
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById(txt + "" + ref).innerHTML = this.responseText;
                    }
                }
                var nom = document.getElementById("nomModif").value;
                var prenom = document.getElementById("prenomModif" ).value;
                var tel = document.getElementById("telModif").value;
                var ad = document.getElementById("adModif").value;
                var cp = document.getElementById("cpModif").value;
                var vi = document.getElementById("viModif").value;
                var mail = document.getElementById("mailModif").value;
    var emailCc = document.getElementById("emailCcModif").value;
                var rem = document.getElementById("remModif").value;
                var seg = document.getElementById("segModif").value;
                var id = document.getElementById("idModif").value;
                // xmlhttp.open("GET", "modifyclient.php?q=" + ref + "&nom=" + nom + "&prenom=" + prenom + "&tel=" + tel + "&ad=" + ad + "&cp=" + cp + "&vi=" + vi + "&mail=" + mail + "&id=" + id + "&rem=" + rem + "&seg=" + seg, true);
                // xmlhttp.send();
                xmlhttp.open("GET", "modifyclient.php?q=" + ref + "&nom=" + nom + "&prenom=" + prenom + "&tel=" + tel + "&ad=" + ad + "&cp=" + cp + "&vi=" + vi + "&mail=" + mail + "&emailCc=" + emailCc + "&id=" + id + "&rem=" + rem + "&seg=" + seg, true);
    xmlhttp.send();
            }
        </script>

        <?php 
            include("menu.php");     
        ?>
        <div class="page-section container-fluid col-lg-6 mx-auto my-5" id="client_form">
            <!--tableau liste client -->
            <?php     
                if (isset($msg)) echo $msg; 
            ?>
            <h3 class="mx-auto">Nouveau Client</h3>
            <form method="post" >
                <input type='hidden'  name='action' value='addclient' />

                <div class="row">
                    <fieldset class="col-sm ">
                        <h4>Coordonnées du client</h4>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="nom">Nom<span>*</span></label>
                                <input type="text" name="nom" id="nom" class="form-control " required autofocus />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="prenom">Prénom<span>*</span></label>
                                <input type="text" name="prenom" id="prenom" class="form-control " required />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="tel">Téléphone<span>*</span></label>
                            <input type="text" name="tel" id="tel" class="form-control" placeholder="069" required />
                        </div>
                        <div class="form-group">
                            <label for="adresse">Adresse<span>*</span></label>
                            <input type="text" name="adresse" id="adresse" class="form-control" required />
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label for="cp">Code Postal<span>*</span></label>
                                <input type="text" name="cp" id="cp" class="form-control" placeholder="974--" required />
                            </div>
                            <div class="form-group col-md-5">
                                <label for="ville">Ville<span>*</span></label>
                                <input type="text" name="ville" id="ville" class="form-control" placeholder="Saint-" required />
                            </div>
                        </div>

                        <h4>Informations complémentaires</h4>
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="email@email.com" />
                        </div>
                        <div class="form-group">
                            <label for="email_cc">E-mail CC (séparer par des virgules)</label>
                            <textarea name="email_cc" id="email_cc" class="form-control" rows="2" placeholder="email1@email.com, email2@email.com"></textarea>
                            <small class="form-text text-muted">Vous pouvez saisir plusieurs adresses email séparées par des virgules</small>
                        </div>
                    <!--REMISE REMPLACÉ PAR SEGMENTATION-->
                        <div class="form-group" hidden>
                            <label for="remise">Remise</label>
                            <input type="text" name="remise" id="remise" class="form-control" placeholder="0692123456" />
                        </div>

                        <div class="form-group">
                        <label for="segment">Segment</label>
                        <select name="segment" id="segment" class="form-control">
                        <option value="">Veuillez choisir une catégorie</option>
                            <?php 
                            
                                $sql = "SELECT nomsegment FROM `segmentation`";
                                $smt = $bdd->query($sql);
                                $segment = $smt->fetchAll();   

                                foreach ($segment as $key => $val) {
                                    echo '<option value="'.$val["nomsegment"].'">'.strtoupper($val["nomsegment"]).'</option>';
                                }

                            ?>
                            </select>
                        </div>
                    </fieldset>
                </div>
                <div class="col-lg-3 mx-auto">
                    <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Valider</button>
                </div>
            </form>
        </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="client_list">
            <h3>Liste des clients</h3>

            <!-- 05/06/2020 Modifier pour afficher en prioriter des pages contenant peu d'entités par page -->

            <table id="newTableClient" class="display table" width="100%" />

            <!--Modal de suppression -->

             <div class="modal fade" id="supprModal" tabindex="-1" role="dialog" aria-labelledby="supprModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <!-- Contenus dynamique -->
                </div>
             </div>

            <!-- Fin de modal de suppression -->

            <!-- Modal de modification -->

            <div class="modal fade" id="modalModification" tabindex="-1" role="dialog" aria-labelledby="modalModificationLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
  
                        </div>
                    </div>
                </div>

            <!-- Fin de modal de modification -->
        </div>
    </body>

</html>
