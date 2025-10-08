<!DOCTYPE html>
<!--
Script "Page Famille"
-->

<?php $menustatus = 8; 

?>
<html>


    <?php require ('./view/header.php');
 
    require_once('./config/conx.php');

    $bdd = conx_bdd();
    
    $result = $bdd->query('SELECT * FROM famille');
    $listFamille = $result->fetchAll();

    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {
 
            case 'addFamille' : 
                if (isset( $_POST['designationFamille'] ) ){
                    $rs3 = add_famille($_POST['designationFamille'], floatval ($_POST['TVAFamille']));
                    if ($rs3 != false){
                        echo "<meta http-equiv='refresh' content='0'>";
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> L\'ajout de la classe a échoué.
                                </div>';
                    }
                }
                break ; 

            case 'modif' : 
                if (isset( $_POST['id'] ) ){
                    $rs5 = modif_famille($_POST['id'], $_POST['designation'], $_POST['tva']);

                    if ($rs5 != false){
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>Modification réussi !</strong> La famille '. $rs5 .' a bien été mise a jour.
                                    </div>';
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> La famille n\'a pas été mise a jour.
                                </div>';
                    }
                }
                break ;

            case 'deleteFamille' : 
                if (isset( $_POST['idFamille'] ) ){
                    $sql = 'delete from famille where id=:idFamille';
                    $stmt = $bdd->prepare($sql);
                    $rs = $stmt->execute(array( ':idFamille' => $_POST['idFamille'] ) );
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

// Gestion des bouton modifier

$(document).on('click', '.modifBtn', function(){
    $('.dynamicModifModal').load('php/tableFamille/modifFamilleModal.php?id='+$(this).attr('value'),function(e){
        $('#modalModification').modal({show:true});
     });
});

// Gestion des boutons de suppression

$(document).on('click', '.supprBtn', function(){
    $('.dynamicSupprModal').load('php/tableFamille/supprFamilleModal.php?id='+$(this).attr('value'),function(){
        $('#supprModal').modal({show:true});
    });
});


// Récupération des information des articles, chargé dans la variable dataSet

$(document).ready(function(){
    var familleSet = $.parseJSON($.ajax({
        url:  'php/tableArticle/allFamilleReq.php',
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations des articles et les boutons

$(document).ready(function() {
    $('#tableFamille').DataTable( {
        data: familleSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        columns: [
            { title: "id" },
            { title: "Designation" },
            { title: "TVA(%)",
              "render": function (data) {
                            return Math.round((data * 100 + Number.EPSILON) * 10000) / 10000;
                        }},
            {
                'data': "id", 
                "searchable": false,
                 'render': function (data, type, row) {
                   return '<button type="button" class="modifBtn btn btn-outline-danger btn-rounded btn-block" value="'+ data +'">Modifier</button>'
               }
            },
            {
                'data': "id",
                "searchable": false,
                 'render': function (data, type, row) {
                       return '<button type="button" class="supprBtn btn btn-outline-danger btn-rounded btn-block" value="'+ data +'">Supprimer</button>'
               }
            }
        ]});
    });
});


</script>

    <body>

        <?php 
            include("menu.php");     
        ?>
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto my-5" id="page_famille">

        <h3 class="mx-auto pb-5">Famille d'article - TVA</h3>
            <?php     
                if (isset($msg)) echo $msg; 
            ?>
            <button type="button" class="btn btn-primary btn-lg btn-block"  data-toggle="modal" data-target="#modalAjoutFamille">
              <div class="py-1">Ajouter une famille</div>
            </button>
        </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="famille_list">
            <h3>Liste des familles</h3>
            <table id="tableFamille" class="display table" width="100%" />

        <!-- Modal ajout de famille -->
        <div class="modal fade" id="modalAjoutFamille" tabindex="-1" role="dialog" aria-labelledby="modalAjoutFamilleTitle" aria-hidden="true" >
              <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title"> Nouvelle Famille :</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                         <form method="post" >
                            <input type='hidden' name='action' value='addFamille' />
                                <fieldset >
                                    <div class="form-row mt-2 ">
                                        <div class="form-group col-md-8">
                                            <label for="nom">Désignation</label>
                                            <input type="text" name="designationFamille" id="designationFamille" class="form-control " tabindex="30" required autofocus />
                                        </div>
                                        <div class="col-md-4" > 
                                            <label for="nom">TVA (%)</label>
                                            <input type="text" name="TVAFamille" id="TVAFamille" class="form-control " tabindex="31" value="0" required autofocus />
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-md-auto">
                                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-1 " tabindex="32" id="ajouterFamilleBtn" type="submit">Valider</button>
                                        </div>
                                    </div>
                                </fieldset>
                        </form>
                    </div>
              </div>
            </div>
        </div>
        <!-- Fin ajout de famille -->

         <!-- Modal de modification -->

            <div class="modal " id="modalModification" tabindex="-1" role="dialog" aria-labelledby="modalModificationLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
                        <div class="modal-content dynamicModifModal">
  
                        </div>
                    </div>
                </div>

            <!-- Fin de modal de modification -->

            <!--Modal de suppression -->

             <div class="modal fade" id="supprModal" tabindex="-1" role="dialog" aria-labelledby="supprModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered dynamicSupprModal" role="document">
                    <!-- Contenus dynamique -->
                </div>
             </div>

            <!-- Fin de modal de suppression -->

    </body>

</html>
