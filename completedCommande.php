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
 
            case 'addAccompte' :
                $rs = addAccompte( $_POST['commandeID'], $_POST['accompte'], $_POST['methode']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> L\'accompte de '.$_POST['accompte'] . '€ pour le devis N°'.NDEV.'-'.$rs.'  à bien été ajouté !</strong>
                                </div>';
                }else{
                    //erreur
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Erreur !</strong> Le reglement de l\'accompte à échoué.
                            </div>';
                }
            
            break ;

            case 'arriver' :
                $rs = commandeSetDateArrive( $_POST['commandeID'], $_POST['dateArrive']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> La commande N°'.NBDC.'-'.$rs.' est bien mise à jour!</strong>
                                </div>';
                }else{
                    //erreur
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Erreur !</strong> L\'ajout de la date d\'arrivée à échoué.
                            </div>';
                }
            
            break ;

            case 'validFacture' :
                $rs = commandeToFacture( $_POST['commandeID']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> La facture '.NFAC.'-'.$rs.' de la commande N°'.$_POST['commandeID'].' a été produite!</strong>
                                </div>';
                }else{
                    //erreur
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Erreur !</strong> La création de la facture a échoué.
                            </div>';
                }
            
            break ;

            case 'modifCommentaire' :
                $rs = modifCommentaireCmd($_POST['id'], $_POST['newComment']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> Le commentaire de la commande '.NBDC.'-'.$_POST['id'] . ' est bien modifié !</strong>
                                </div>';
                }else{
                    //erreur
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Erreur !</strong> La modification de commentaire a échoué.
                            </div>';
                }
            break;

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
    var devisSet = $.parseJSON($.ajax({
        url:  'php/commande/secondCommandeType.php',
        dataType: "json", 
        async: false
    }).responseText);

// Filtre Custom
$.fn.dataTable.ext.search.push(
    function( settings, data, dataIndex ) {
        var solde = parseFloat( data[6] ) || 0;
        var status = parseFloat(data[10]);
        if ($('#soldeNot0Box').is(":checked") && solde !=0)
        {
            return true;
        }
        else if ($('#solde0Box').is(":checked") && solde ==0 && status == 4)
        {
            return true;
        }
        else if ($('#toFactureBox').is(":checked") && status == 2)
        {
            return true;
        }
        else if (!$('#solde0Box').is(":checked") && !$('#soldeNot0Box').is(":checked") && !$('#toFactureBox').is(":checked"))
        {
            return true;
        }
        return false;
    }
);

// Generation de la DataTable qui contient les informations  et les boutons

$(document).ready(function() {
     $table = $('#tableCommande').DataTable( {
        "createdRow": function( row, data, dataIndex){
            if( data['status'] ==  2){
                
            }
            else if ( data['status'] == 4){
                if( data['solde'] > 0){
                    $( row ).css( "background-color", "#94CEEA" );
                }else{
                    $( row ).css( "background-color", "#6EBF6E" );
                }
            }
        },
        data: devisSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        order: [[ 7, "desc" ]],
        "columnDefs": [
            { "width": "8%", "targets": 0},
            { "width": "15%", "targets": 1 },
            { "width": "7%", "targets": 2 },
            { "width": "15%", "targets": 3 },
            { "width": "33%", "targets": 4 },
            { "width": "5%", "targets": 5},
            { "width": "5%", "targets": 6 },
            { "width": "5%", "targets": 7},
            { "width": "8%", "targets": 8 },
            { "width": "5%", "targets": 9 },
            {
                "targets": [7],
                render: (data, type, row) => {
                    const parties = data.split('-');
                    return `${parties[2]}/${parties[1]}/${parties[0]}`;
                    
                }
            },
            {
                "targets": [8],
                render: (data, type, row) => {
                    if(data != null){
                        const parties = data.split('-');
                        return `${parties[2]}/${parties[1]}/${parties[0]}`;
                    }
                    return '';
                    
                }
            }
        ],
        columns: [
            { title: "Bon n°",
              data: 'id',
              "render": function(data,type, row){
                return '<a class="btn btn-primary" target="_blank" href="fpdf/Bon de commande effectue.php?q='+row['id']+'">'+'<?php echo NBDC;?>'+'-'+data+'</a>';
            }},
            { title: "Client",
              "render": function (data,type, row ) {
                            return row['nom'] + ' ' + row['prenom'];
                        }},
            { title: "N° Tel", data:'tel'  },
            { title: "Adresse Mail", data:'email'  },
            { title: "Commentaire", data:'commentaire'  },
            { title: "Montant",
                data:'montant', 
                'render': function (data, type, row){
                    if (row['status'] == 2){
                        return '-';
                    }
                    return data + ' €';
            }},
            { title: "Solde", 
                data:'solde',
                'render': function (data, type, row){
                    if (row['status'] == 2){
                        return '-';
                    }
                    return data + ' €';
            }},
            { title: "Date de commande", data:'dateCommande'  },
            { title: "Date d'arrivé", data:'dateArrive'  },
            {
                'data': "id",
                "searchable": false,
                 'render': function (data, type, row) {
                    if(row['status'] == 2){
                                   return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="btn dropdown-item commentaireBtn" value="'+row['id']+'" >Modifier commentaire</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#dateArriveModal" onclick="dateArrive('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Entrer une date d\'arrivée</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#confirmFactureModal" onclick="confirmFactureOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Creer la facture</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button></div>';
                   }
                   else if(row['status'] == 4){
                                   return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a class="btn dropdown-item" href="facturation.php?id='+row['factureID']+'" >Voir Facture</a><button  type="button" class="btn dropdown-item commentaireBtn" value="'+row['id']+'" >Modifier commentaire</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#dateArriveModal" onclick="dateArrive('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Entrer une date d\'arrivée</button></div>';
                   }
               }
            },
            {
                title: 'status',
                "visible": false,
                data: 'status',
            }
        ]});

        //Gestion des boutons checkbox
        $('#solde0Box').click(function() {
           $('#soldeNot0Box').prop('checked', false);
           $('#toFactureBox').prop('checked', false);

           $table.draw();
        });

        $('#soldeNot0Box').click(function() {
            $('#solde0Box').prop('checked', false);
            $('#toFactureBox').prop('checked', false);

           $table.draw(); 
        }); 

        $('#toFactureBox').click(function() {
            $('#solde0Box').prop('checked', false);
            $('#soldeNot0Box').prop('checked', false);

           $table.draw(); 
        }); 

    });
});

function dateArrive(commandID, nom){
    $('#nomClient2').text(nom);
    $('#commandeActionID2').val(commandID);

}
function addAccompteOpen(commandeID, montant, accompte, header, getRow) {
    $('#commandeIDV').val(commandeID);
    $('#montantV').text(montant);
    $('#accompteV').text(accompte);
    $('#headerV').text(header);
    
}

function cancelModalOpen(commandeID, nom){
    $('#commandeActionID3').val(commandeID);
    $('#nomClient3').text(nom);
}

function confirmFactureOpen(commandeID, nom){
    $('#commandeActionID4').val(commandeID);
    $('#nomClient4').text(nom);
}

function confirmAccompte(){

    $.ajax({
       url : 'php/devis/addAccompte.php',
       type : 'POST',
       data: $('#accompteForm').serialize(),
       dataType : 'json', 
       success : function(code_html, statut){
           console.log('sucess: ' + code_html);
       },

       error : function(resultat, statut, erreur){
         console.log('error');

       },
       complete : function(resultat, statut){
        location.reload();
       }
    });

}

function confirmCommandOpen(commandeID, nom){
    $('#commandeActionID').val(commandeID);
    $('#nomClient').text(nom);
}

$(document).on('click', '.commentaireBtn', function(){
    $('.dynamicCommentaire').load('php/commande/modifComm.php?id='+$(this).attr('value'),function(e){
        $('#commentaireModal').modal({show:true});
     });
});

</script>

    <body>

        <?php 
            include("menu.php");     
        ?>
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto mt-5 pb-0 mb-0" id="page_completedCommande">
            <div class="row justify-content-center" >
                <h1>Historique des commandes</h1>
            </div>
                <?php     
                    if (isset($msg)) echo $msg; 
                ?>
        </div>

            <div class="row justify-content-center mt-5">
                <div class="col-3">
                    <h5>Avec facture</h5>
                    <div ><input class="mx-1 "  type="checkbox" name="type" id="solde0Box">Déjà soldé</div>
                    <div ><input class="mx-1 "  type="checkbox" name="type" id="soldeNot0Box">Reste à payer</div>
                </div>
                <div class="col-3">   
                    <h5>Commande uniquement</h5>
                    <div class="mx-2"><input class="mx-1 "  type="checkbox" name="type" id="toFactureBox">Reste à facturer</div>
                </div>
            </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="commandeList">
            <h3>Liste des commandes</h3>
            <table id="tableCommande" class="display table " width="100%" />

         </div>



         <!--Modal de Changement de Commentaire  -->

         <div class="modal fade" id="commentaireModal" tabindex="-1" role="dialog" aria-labelledby="commentaireModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document">
                <div class="modal-content dynamicCommentaire">
                        <!-- Contenus dynamique -->                        
                </div>
            </div>
        </div>
     </div>

        <!-- Fin de modal de Commentaire  -->

        <!-- Modal de confirmation de commande arrivée -->

     <div class="modal fade" id="dateArriveModal" tabindex="-1" role="dialog" aria-labelledby="dateArriveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document">
            <div class="modal-content">
                <form method="post">
                  <div class="modal-header">  
                    <h5 class="modal-title">Valider l'arrivée de la commande</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                  </div>  
                  <div class="modal-body">
                    <p>Sélectionnez la date d'arrivée de la commande de <bold style="font-weight: bold;" id="nomClient2"></bold>.</p>
                    <div class="col-6 pl-0 ml-0"><input class="form-control" type="date" name="dateArrive" id="dateArrive" value="<?php echo date('Y-m-d');?>" /></div>
                    <input hidden name="action" value="arriver" />
                    <input hidden name="commandeID" id="commandeActionID2" value="" />
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                    <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" type="submit">Valider</button>
                </div> 
                </form>        
            </div>
        </div>
    </div>
 </div>

<!-- Fin de confirmation de commande arrivée-->

    <!-- Modal de confirmation de commande annulé -->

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
                    <p>Valider pour confirmer <span>l'annulation de la commande</span> de <bold style="font-weight: bold;" id="nomClient3"></bold>.</p>
                    <input hidden name="action" value="cancelCmd" />
                    <input hidden name="commandeID" id="commandeActionID3" value="" />
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                    <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="validCmdBtn3" type="submit">Valider</button>
                </div> 
                </form>        
            </div>
        </div>
    </div>
 </div>

<!-- Fin de confirmation de commande annulée-->

<!-- Modal de confirmation de facturation -->

     <div class="modal fade" id="confirmFactureModal" tabindex="-1" role="dialog" aria-labelledby="confirmFactureModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document">
            <div class="modal-content">
                <form method="post">
                  <div class="modal-header">  
                    <h5 class="modal-title">Valider création de la facture associé à cette commande.</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                  </div>  
                  <div class="modal-body">
                    <p>Validez pour confirmer la création de la facture de la commande de <bold style="font-weight: bold;" id="nomClient4"></bold>.</p>
                    <input hidden name="action" value="validFacture" />
                    <input hidden name="commandeID" id="commandeActionID4" value="" />
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                    <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="validFacture" type="submit">Valider</button>
                </div> 
                </form>        
            </div>
        </div>
    </div>
 </div>

<!-- Fin de confirmation de facturation -->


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
        sendMail(mailID,'PHPMailer/sendBonEffectue.php', $('#mailComment').val());
    } 
</script>