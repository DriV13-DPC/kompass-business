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

            case 'cancelCmd' :
                $rs = cancelCommande($_POST['commandeID']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> L\'annulation de la commande '.NBDC.'-'.$_POST['commandeID'] . ' est effectué !</strong>
                                </div>';
                }else{
                    //erreur
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Erreur !</strong> L\'annulation a échoué.
                            </div>';
                }
            break;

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



// Récupération des information des commande, chargé dans la variable dataSet

$(document).ready(function(){
    var commandeSet = $.parseJSON($.ajax({
        url:  'php/commande/thirdCommandeType.php',
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations  et les boutons

$(document).ready(function() {
    $('#tableCommande').DataTable( {
        "createdRow": function( row, data, dataIndex){
            if( data['status'] ==  2){
                if( data['solde'] > 0){
                    $( row ).css( "background-color", "#94CEEA" );
                }else{
                    $( row ).css( "background-color", "#6EBF6E" );
                }
            }
        },
        data: commandeSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        order: [[ 0, "desc" ]],
        "columnDefs": [
            { "width": "6%", "targets": 0},
            { "width": "15%", "targets": 1 },
            { "width": "7%", "targets": 2 },
            { "width": "15%", "targets": 3 },
            { "width": "40%", "targets": 4 },
            { "width": "5%", "targets": 5},
            { "width": "5%", "targets": 6 },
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
            { title: "Accompte",
                data:'accompte', 
                'render': function (data, type, row){
                    return data + ' €';
            }},
            {
                'data': "id",
                "searchable": false,
                 'render': function (data, type, row) {
                    if(row['status'] == 3){
                       return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="btn dropdown-item commentaireBtn" value="'+row['id']+'" >Modifier commentaire</button></div>';
                   }
               }
            }
        ]});
    });
});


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
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto mt-5 pb-0 mb-0" id="page_devis">
            <div class="row justify-content-center" >
                <a class="btn mr-2" role="button" href="commandeIndex.php" style="background-color: #A0A0A0; width: 120px; color: white; font-weight: bold; font-size: 20px; margin-right: 0px" ><div class="row align-items-center "> <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img"> <span  style="color: white; padding-left: 10px;">Retour</span> </div> 
                </a><h1>Historique des commandes annulées</h1>
            </div>
                <?php     
                    if (isset($msg)) echo $msg; 
                ?>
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

    </body>

</html>

