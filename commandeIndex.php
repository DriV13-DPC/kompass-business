<!DOCTYPE html>
<!--
Script "Page Devis"
-->

<?php $menustatus = 9; 

?>
<html>


    <?php require ('./view/header.php');
    require_once('./config/var_nmclt.php');
    require_once('./config/conx.php');

    $bdd = conx_bdd();

    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {
 
            case 'modif' :
                $rs = modifCommande($_POST['commentaire'], $_POST['jsonListArticle'], $_POST['tarif'], $_POST['commandeID'], $_POST['status'], $_POST['dateCommande']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> Modification du bon de commande N°'.NBDC.'-'.$rs.' réussi !</strong>
                                </div>';
                }else{
                    //erreur
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Erreur !</strong> La modification à échoué.
                            </div>';
                }
            
            break ;
            case 'addAccompte' :
                $rs = addAccompteCommande( $_POST['commandeID'], $_POST['accompte'], $_POST['methode']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> L\'accompte de '.$_POST['accompte'] . '€ pour la commande N°'.NBDC.'-'.$rs.'  à bien été ajouté !</strong>
                                </div>';
                }else{
                    //erreur
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Erreur !</strong> Le règlement de l\'accompte à échoué.
                            </div>';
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



// Récupération des information des devis, chargé dans la variable dataSet

$(document).ready(function(){
    var commandeSet = $.parseJSON($.ajax({
        url:  'php/commande/firstCommandeType.php',
        dataType: "json", 
        async: false
    }).responseText);


// Filtre Custom
$.fn.dataTable.ext.search.push(
    function( settings, data, dataIndex ) {
        var solde = parseFloat( data[10] ) || 0;
 
        if ($('#soldeNot0Box').is(":checked") && solde !=0)
        {
            return true;
        }
        else if ($('#solde0Box').is(":checked") && solde ==0)
        {
            return true;
        }
        else if (!$('#solde0Box').is(":checked") && !$('#soldeNot0Box').is(":checked"))
        {
            return true;
        }
        return false;
    }
);

// Generation de la DataTable qui contient les informations  et les boutons

$(document).ready(function() {
    $table =  $('#tableCommande').DataTable( {
        "createdRow": function( row, data, dataIndex){
            if( data['status'] ==  0){
                $( row ).css( "background-color", "#E0E0E0" );
            } else if (data['status'] == 1 ){
                $( row ).css( "background-color", "#ADEBAC" );
            }
        },
        data: commandeSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        order: [],
        "columnDefs": [
            { "width": "8%", "targets": 0 },
            { "width": "5%", "targets": 5},
            { "width": "5%", "targets": 6 },
            { "width": "5%", "targets": 7 },
            { "width": "5%", "targets": 8 },
            { "width": "5%", "targets": 9 },
            { targets: [5],
                render: (data, type, row) => {
                    const parties = data.split('-');
                    return `${parties[2]}/${parties[1]}/${parties[0]}`
                }
            }
        ],
        columns: [
            { title: "Bon n°",
              data: 'id',
              "render": function(data,type, row){
                return '<a class="btn btn-primary" target="_blank" href="fpdf/Bon de commande.php?q='+row['id']+'">'+'<?php echo NBDC;?>'+'-'+data+'</a>';
            }},
            { title: "Client",
              "render": function (data,type, row ) {
                            return row['nom'] + ' ' + row['prenom'];
                        }},
            { title: "N° Tel", data:'tel'  },
            { title: "Adresse Mail", data:'email'  },
            { title: "Commentaire", data:'commentaire'  },
            { title: "Création du bon", data:'dateCreation'  },
            { title: "Tarif", data:'tarif',
              "render": function(data,type, row){
                return '<center>'+data + ' €</center>';
            }},
            { title: "Accompte", data:'accompte',
              "render": function(data,type, row){
                return '<center>'+data + ' €</center>';
            }},
            { title: "Date de commande", data:'dateCommande',
            "render": function(data,type,row){
                var date = '';
                if (data != null){
                    date=data;
                }
                return date;
            }},

            {
                'data': "id",
                "searchable": false,
                 'render': function (data, type, row) {
                    if(row['status'] == 0){
                        if(row['sign'] == 0 ){
                            return '<div style="width:70px;"><button type="button" style="background-color: red;" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['id'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\')" >SIGNER</button><a class="btn dropdown-item" href="completeCommande.php?id='+data+'" >Compléter</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div>';
                        }
                       return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a class="btn dropdown-item" href="completeCommande.php?id='+data+'" >Compléter</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div>';
                   }
                   else if (row['status'] == 1){
                    if(row['sign'] == 0){
                        return '<div style="width:70px;"><button type="button" style="background-color: red;" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['id'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\')" >SIGNER</button><a  type="button" class="btn dropdown-item" href="completeCommande.php?id='+data+'">Modifier</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#confirmCommandeModal" onclick="confirmCommandOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Commander</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div>';
                    }
                    return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a  type="button" class="btn dropdown-item" href="completeCommande.php?id='+data+'">Modifier</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#confirmCommandeModal" onclick="confirmCommandOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Commander</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div>';

                   }
               }
            },
            {
                title:"Status",
                "visible" : false, 
                data: "status"
            }
        ]});

        //Gestion des boutons checkbox
        $('#solde0Box').click(function() {
           if($('#soldeNot0Box').is(":checked")){
                $('#soldeNot0Box').prop('checked', false);
           }
           $table.draw();
        });

        $('#soldeNot0Box').click(function() {
            if($('#solde0Box').is(":checked")){
                $('#solde0Box').prop('checked', false);
            }
           $table.draw(); 
        }); 

    });
});

function addAccompteOpen(commandeID, montant, accompte, header, getRow) {
    $('#commandeID').val(commandeID);
    $('#montantV').text(montant);
    $('#accompteV').text(accompte);
    $('#headerV').text(header);
    
}

function confirmCommandOpen(commandeID, nom){
    $('#commandeActionID').val(commandeID);
    $('#nomClient').text(nom);
}

function cancelModalOpen(commandeID, nom){
    $('#commandeActionID2').val(commandeID);
    $('#nomClient2').text(nom);
}
</script>

    <body>

        <?php 
            include("menu.php");     
        ?>
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto mt-5 pb-0 mb-0" id="index_commande">
            <div class="row justify-content-center" >
                <h1>Bon de commande</h1>
                <a class="btn " role="button" href="CreateCommande.php" style="background-color: #A0A0A0; width: 340px; color: white; font-weight: bold; font-size: 20px;height: 54px;margin-left: 20px" >
                    <div class="row align-items-center ">
                        <span  style="color: white; padding-left: 10px; margin-left: 10px">Nouveau Bon de commande</span>
                        <img src="./img/arrow-right.png"  alt="Nouveau Devis" title="Nouveau Devis" class="img">
                    </div> 
                </a>
            </div>
                <?php     
                    if (isset($msg)) echo $msg; 
                ?>
        </div>


        <div>
            <center class="row justify-content-center mt-5">
                <div class="mx-2"><input class="mx-1 "  type="checkbox" name="type" id="solde0Box">A compléter</div>
                <div class="mx-3"><input class="mx-1 "  type="checkbox" name="type" id="soldeNot0Box">A commander</div>
            </center>
        </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="commandeList">
            <h3>Liste des commandes</h3>
            <table id="tableCommande" class="display table " width="100%" />

         </div>

     <!-- Modal accompte pour la commande -->
    <div class="modal fade" id="accompteModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
             <div class="modal-content">
                <form id="accompteForm"  method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="commentaireModalTitle">Ajouter un accompte pour <span id="headerV" style="color: black;"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                        <input hidden name="action" value="addAccompte" />
                        <input hidden name="commandeID" id="commandeID" value="" />
                        <div class="col-sm-12">
                            <h6>Ajoutez un nouveau réglement d'accompte pour cette commande :</h6>
                            <div class="ml-1 form-group row align-items-baseline">
                                <label for="accompte">Accompte </label>
                                <div class="col-3">
                                    <input style="text-align: right;" name="accompte" id="accompte" class="form-control" value="0" />
                                </div>€ 
                                <div class="col-5">
                                     <select class="form-control" name="methode" tabindex="11" id="methode" required>
                                        <?php 

                                        $listMP= $bdd->query("SELECT * FROM moyendepaiement ");
                                        $MP= $listMP->fetchAll();
                                        foreach ($MP as $row => $moyen) {
                                            if($moyen['moyen'] == 'CB'){
                                                echo '<option selected value="'.$moyen['id'] . '">'. $moyen['moyen'] . '</option>';
                                              }else {
                                                echo '<option value="'.$moyen['id'] . '">'. $moyen['moyen'] . '</option>';
                                              }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    <div class="col">
                        <div>Accompte total versé : <span id="accompteV"></span>€ </div>
                        <div>Montant Total : <span id="montantV"></span>€</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary" >Valider</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Fin modal accompte pour la commande -->


    <!-- Modal de confirmation de commande réalisé -->

     <div class="modal fade" id="confirmCommandeModal" tabindex="-1" role="dialog" aria-labelledby="confirmCommandeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document">
            <div class="modal-content">
                <form method="post" action="proceedCommande.php" >
                  <div class="modal-header">  
                    <h5 class="modal-title">Valider la réalisation de la commande</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                  </div>  
                  <div class="modal-body">
                    <p>Cliquez sur valider pour confirmer la réalisation de la commande de <bold style="font-weight: bold;" id="nomClient"></bold>.</p>
                    <p><span>*</span>Selectionnez la date dans la page de modification de la commande pour une date différente de la date actuelle.</p>
                    <input hidden name="action" value="validCmd" />
                    <input hidden name="commandeID" id="commandeActionID" value="" />
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                    <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="validCmdBtn" type="submit">Valider</button>
                </div> 
                </form>        
            </div>
        </div>
    </div>
 </div>

<!-- Fin de confirmation de commande réalisé-->


    <!-- Modal de confirmation de commande annulée -->

     <div class="modal fade" id="cancelCommandeModal" tabindex="-1" role="dialog" aria-labelledby="cancelCommandeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document">
            <div class="modal-content">
                <form method="post" action="canceledCommande.php" >
                  <div class="modal-header">  
                    <h5 class="modal-title">Valider l'annulation de la commande</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                  </div>  
                  <div class="modal-body">
                    <p>Valider pour confirmer <span>l'annulation de la commande</span> de <bold style="font-weight: bold;" id="nomClient2"></bold>.</p>
                    <input hidden name="action" value="cancelCmd" />
                    <input hidden name="commandeID" id="commandeActionID2" value="" />
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                    <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="validCmdBtn2" type="submit">Valider</button>
                </div> 
                </form>        
            </div>
        </div>
    </div>
 </div>

<!-- Fin de confirmation de commande annulée-->


 <!-- Modal d'envoie de mail  -->

     <div class="modal fade" id="sendModal" tabindex="-1" role="dialog" aria-labelledby="sendModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document">
            <div class="modal-content">
                  <div class="modal-header">  
                    <h5 class="modal-title">Envoyer un mail</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                  </div>  
                  <div class="modal-body">
                    <p>Veuillez confirmer votre requête pour envoyer le mail.</p>
                    <label>Commentaire </label> (apparaît sur le mail)
                    <textarea class="form-control" id="mailComment"></textarea>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                    <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" onclick="confirmMail()" type="button">Valider</button>
                </div>       
            </div>
        </div>
    </div>
 </div>

<!-- Fin d'envoie de mail de mail-->


 <!-- Modal de signature  -->

         <div class="modal fade" id="signModal" tabindex="-1" role="dialog" aria-labelledby="signModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                      <div class="modal-header"> 
                        <strong>Entrez la signature du client</strong>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                      </div>  
                      <div class="modal-body">
                        <center>
                            <?php 
                                require ('./sigcapture/SigCaptX.php');
                                ?>
                        </center>
                      </div>     
                </div>
            </div>
        </div>
     </div>

    <!-- Fin de modal de signature-->
    
    </body>

</html>

<script>
function sendMail(id,urlStr, comment){
        $.ajax({
           url : urlStr,
           type : 'POST',
           data: {"q" : id,
                "commentaire" : comment},
           dataType : 'json', 
           success : function(code_html, statut){
               console.log('sucess: ' + code_html);
                $('#mailComment').val('');
           },

           error : function(resultat, statut, erreur){
             console.log('error');

           },
           complete : function(resultat, statut){
                alert("Mail envoyé!");
           }
        });
    }

    var mailID = -1;

    function openValid(id){
        mailID = id;
        $('#sendModal').modal('toggle');
        $('#mailComment').val('')
    }

    function confirmMail(){
        $('#sendModal').modal('toggle');
        sendMail(mailID,'PHPMailer/sendBonCommande.php', $('#mailComment').val());

    }



// FNC De signature

var docType = ""; // docType correspond au nom qui sera affiché sur la signature
var signatory1 = '' ;
var signatory2 = '';
var fullname = '';  
var reason = '';
var idOfSignature = 0;

function openSignature(id, nom, prenom){

  $('#signModal').modal('toggle');

  signatory1 = prenom;
  signatory2 = nom;
  fullname = prenom +" "+nom;
  idOfSignature = id;

  reason = "Bon de commande";
  docType = "COM_"+id;

  $('#typeSignature').val(docType);
}


function pageDependantFunction(){
    $.ajax({
        url: './php/signature/signCommande.php',
        type : 'POST',
        data : {
            "id" : idOfSignature
        },
        dataType : 'json', 
           success : function(code_html, statut){
               console.log('Base de donnée : signature OK ' + code_html);
           },

           error : function(resultat, statut, erreur){
             console.log('error');

           },
           complete : function(resultat, statut){
                console.log("Validation en BDD de la signature");
                window.location.reload();
           }
    })
} 
</script>