<!DOCTYPE html>
<!--
Script "Page entrée-sortie"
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
            case 'gestion': 
                if ( !empty($_POST['quantiteGestion']) ){
                    if($_POST['entre'] == 1 && is_numeric($_POST['quantiteGestion']) ){
                        $gs = entreArticle( $_POST['idGestion'], $_POST['quantiteGestion']);
                        
                        if ($gs != false){
                            $msg =  '  <div class="alert alert-success alert-dismissible">
                                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                        <strong>Entrée en stock!</strong> L\'article N°'. $gs .' a été mis à jours.
                                        </div>';
                        }else{
                            //erreur
                            $msg = ' <div class="alert alert-danger alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>Erreur !</strong> La quantité n\'a pas été modifié, vérifier le formulaire.
                                    </div>';
                        }
                    }
                    else if ( is_numeric($_POST['quantiteGestion']) && $_POST['entre'] == 0){
                        $gs = sortieArticle( $_POST['idGestion'], $_POST['quantiteGestion']);
                        
                        if ($gs != false){
                            $msg =  '  <div class="alert alert-success alert-dismissible">
                                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                        <strong>Sortie de stock!</strong> L\'article N°'. $gs .' a été mis à jours.
                                        </div>';
                        }else{
                            //erreur
                            $msg = ' <div class="alert alert-danger alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>Erreur !</strong> La quantité n\'a pas été modifié, vérifier le formulaire.
                                    </div>';
                        }
                    } 
                    else {
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> Entrez une quantité valide.
                                </div>';
                    }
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

// Gestion des bouton modifier article

$(document).on('click', '.modifBtn', function(){
    $('.dynamicModifModal').load('php/tableArticle/modifArticleModal.php?id='+$(this).attr('value'),function(e){
        $('#modalModification').modal({show:true});
     });
});

// Gestion des boutons de suppression d'article

$(document).on('click', '.supprBtn', function(){
    $('.dynamicSupprModal').load('php/tableArticle/supprArticleModal.php?id='+$(this).attr('value'),function(){
        $('#supprModal').modal({show:true});
    });
});

//Autocomplétion de l'entrée - sortie de stock

$(function(){
    $(".rechercheStockClass").autocomplete({
                source: "findArticle.php",
                minLength: 1,
                select: function (event, ui) {
                    $('#idGestion').val(ui.item.id);
                    $('#idStock').text(ui.item.id);
                    $('#designationStock').text(ui.item.designation);
                    if( ui.item.type == 'Service'){
                        $('#quantiteActuelleStock').text('Service(' + ui.item.quantite +')' );
                    }else {
                        $('#quantiteActuelleStock').text(ui.item.quantite);
                    }
                }
            });
});
    var dataSet = $.parseJSON($.ajax({
        url:  'php/tableStock/allHistoriqueGet.php',
        dataType: "json", 
        async: false
    }).responseText);


$(document).ready(function() {
    $('#tableArticle').DataTable( {
        data: dataSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        order: [[ 0, "desc" ]],
        "columnDefs": [
            { "targets": 4,
              "render": (data, type, row) => {
                const parties = data.split('-');
                return `${parties[2]}/${parties[1]}/${parties[0]}`;
              }
            }
        ],
        columns: [
            { title: "id" },
            { title: "Article" },
            { title: "Quantite" },
            { title: "Entrées sorties",
              "render": function (data) {
                if( data == 1 ){
                    return 'Entrée';
                }else{
                    return 'Sortie';
                }
            }},
            { title: "Date",
            },
        ]});
    });




</script>

    <body>

        <?php 
            include("menu.php");     
        ?>
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto my-5" id="page_famille">

        <h3 class="mx-auto pb-5">Entrée et sortie de stock</h3>
            <?php     
                if (isset($msg)) echo $msg; 
            ?>
            <button type="button" class="btn btn-primary btn-lg btn-block"  data-toggle="modal" data-target="#modalStock">
              <div class="py-1">Effectuer une entrée / sortie de stock</div>
            </button>
        </div>
        <div class="page-section container-fluid col-lg-11 mx-auto" id="famille_list">
            <h3>Historique des entrées-sorties</h3>
            <table id="tableArticle" class="display table" width="100%" />
        </div>
       

        <!-- Modal gestion stock -->
        <div class="modal fade" id="modalStock" tabindex="-1" role="dialog" aria-labelledby="modalStockTitile" aria-hidden="true" >
          <div class="modal-dialog modal-dialog-centered " role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Ajouter ou retirer du stock:</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                     <form method="post" >
                        <input type='hidden'  name='action' value='gestion' />
                        <div class="col">
                                <div class="form-row ">
                                    <div class="form-group ui-front col-8">
                                        <input type="text" name="rechercheStock" id="rechercheStock" class="form-control rechercheStockClass" placeholder="Rechercher" tabindex="10" autofocus />
                                    </div>
                                    <div class="form-group col-2">
                                        <div class="btn-group btn-group-toggle mx-2" data-toggle="buttons">
                                            <label class="btn btn-danger">
                                                <input type="radio" name="entre" id="entre" value="1" autocomplete="off" required> Entrée
                                            </label>
                                            <label class="btn btn-danger">
                                                <input type="radio" name="entre" id="sortie" value="0" autocomplete="off" required> Sortie
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row my-3">
                                    <div class="col-auto" >
                                         <label for="idStock">Code</label><br>
                                         <p id="idStock"></p>
                                         <input hidden name="idGestion" id="idGestion" />
                                    </div>
                                    <div class="col" >
                                         <label for="designationStock">Désignation</label><br>
                                         <p id="designationStock"></p>
                                    </div>
                                    <div class="col-auto" >
                                         <label for="quantiteActuelleStock">Quantité Actuelle</label><br>
                                         <p id="quantiteActuelleStock"></p>
                                    </div>
                                </div>
                                <div class="form-row mb-2" >
                                    <div class="col-2">
                                        <input class="form-control" name="quantiteGestion" id="quantiteGestion" autocomplete="off" required></input>
                                    </div>
                                    <div class="col">
                                        <p id="descAction" >Quantité à ajouter</p>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <div class="col-lg-3 ">
                                        <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0  " tabindex="20" id="validerGestion" type="submit">Valider</button>
                                    </div>
                                </div>
                        </div>
                    </form>
                </div>
              </div>
            </div>
        </div>
        <!-- Fin modal ajout article -->

    </body>

</html>
