<!DOCTYPE html>
<!--
Script "Page Article"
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
            case 'addArticle': 
                if ( !empty($_POST['designation']) ){
                    $rs2 = add_article( $_POST['famille'], $_POST['designation'], $_POST['quantite'], $_POST['type'], $_POST['prixAchat'],
                        $_POST['prixHT'], $_POST['margePourcent'], $_POST['margeNum'], $_POST['TVA'], $_POST['prixTTC']);
                    
                    if ($rs2 != false){

                        echo "<meta http-equiv='refresh' content='0'>";
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> L\'article n\'a pas été ajouté, vérifier le formulaire.
                                </div>';
                    }
                }
                break; 

            case 'modif' : 
                if (isset( $_POST['id'] ) ){
                    $rs4 = modif_article( $_POST['id'], $_POST['famille'], $_POST['designation'], $_POST['quantite'], $_POST['type'], $_POST['prixAchat'],
                        $_POST['prixHT'], $_POST['margePourcent'], $_POST['margeNum'], $_POST['TVA'], $_POST['prixTTC']);

                    if ($rs4 != false){
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>Modification réussi !</strong> L\'article  "'. $rs4 .'" a bien été mise a jour.
                                    </div>';
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> L\'article n\'a pas été mise a jour.
                                </div>';
                    }
                }
                break ;

            case 'deleteArticle' : 
                if (isset( $_POST['idArticle'] ) ){
                    $sql = 'delete from article where id=:idArticle';
                    $stmt = $bdd->prepare($sql);
                    $rs = $stmt->execute(array( ':idArticle' => $_POST['idArticle'] ) );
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


<script src="js/tableAutomatique.js"></script>

<script type="text/javascript">

// Gestion des bouton modifier article

$(document).on('click', '.modifBtn', function(){
    $('.dynamicModifModal').load('php/tableArticle/modifArticleModal.php?id='+$(this).attr('value'),function(e){
        $('#modalModification').modal({show:true});
            // Gestion du formulaire de modification pour validation et affichage des erreurs
           $('#modifModalForm').validate({
            rules :{
                designation : "required",
                type : "required",
                famille : "required",
                prixAchat : "required",
                prixHT : "required",
                margePourcent : "required",
                margeNum : "required",
                prixTTC : "required",
                quantite : "required",
                margePourcent : "required",
            },
            messages: {
                designation : "Choissisez un nom",
                type : "Selectionnez le type de l'article",
                famille : "Selectionnez une famille d'article",
                prixAchat : "*",
                prixHT : "*",
                margePourcent : "*",
                margeNum : "*",
                prixTTC : "*",
                quantite : "*",
                margePourcent : "*",
            }
        });
     });
});


// Gestion des boutons de suppression d'article via PHP - affiche la fenetre de supression d'article

$(document).on('click', '.supprBtn', function(){
    $('.dynamicSupprModal').load('php/tableArticle/supprArticleModal.php?id='+$(this).attr('value'),function(){
        $('#supprModal').modal({show:true});
    });
});

// gestion du btn d'ajout d'article via ajax

$(document).on('click', '#ajouterFamilleBtn', function(){
    var idFamilleFix = 0;
    $.ajax({
       url : 'php/tableFamille/addFamille.php',
       type : 'POST',
       data: $('#addFamilleForm').serialize(),
       dataType : 'json', 
       success : function(code_html, statut){
           console.log('sucess: ' + code_html);
               idFamilleFix = code_html;
       },

       error : function(resultat, statut, erreur){
         console.log('error');

       },
       complete : function(resultat, statut){
            var val = parseFloat($('#TVAFamille').val());

            if( val >= 1){
               val = val / 100;
            }

            // La nouvelle famille s'ajoute à la liste des options séléctionnable de manière dynamique sans réaliser un appel au serveur

            $('#famille').append('<option data-attrtva="'+val+'" value="'+idFamilleFix+'">'+$('#designationFamille').val()+'</option>'); 
            $('#modalAjoutFamille').modal('toggle');
            $('#designationFamille').val('');
            $('#TVAFamille').val('0');
       }
    });
});

// Récupération des information des articles, chargé dans la variable dataSet

$(document).ready(function(){

    var dataSet = $.parseJSON($.ajax({
        url:  'php/tableArticle/allArticleReq.php',
        dataType: "json", 
        async: false
    }).responseText);


    // ajout de la modification automatique de la TVA en fonction du choix de la famille d'article
    $(document).on('change', '.familleClass', (event) => {

            $('.TVAClass').val( event.target.options[event.target.selectedIndex].dataset.attrtva *100);
            $('.TVAvalue').text(event.target.options[event.target.selectedIndex].dataset.attrtva *100);

            if($('.prixAchatClass').val() != '' && $('.prixHTClass').val() !='' ){

                var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                $('.prixTTCClass').val(parseFloat((T + Number.EPSILON).toFixed(2)));
             }

         });

        // Si il s'agit d'un service, il n'y a pas de stock a proprement parlé:

    $(document).on('change', '.typeClass',  (event) => {
            if(event.target.value == 'Service'){
              $('.quantiteClass').val(0);
              $('.prixAchatClass').val(0);
              $('.margeNumClass').val($('.prixHTClass').val());
              $('.margePourcentClass').val(100);
            }
            else {
              $('.quantiteClass').val('');
            }

        })

    $(document).on('change', '.prixHTClass', function(e) {
        if(e.originalEvent){

            if($('.prixAchatClass').val() != '' ){

                if( $('.prixAchatClass').val() == 0){
                    $('.margePourcentClass').val(100);
                }
                else {
                    var MP = ((($('.prixHTClass').val() - $('.prixAchatClass').val() )/ $('.prixAchatClass').val())) *100 ;
                    $('.margePourcentClass').val(parseFloat(MP + Number.EPSILON).toFixed(2)) ;
                }
                var MN = $('.prixHTClass').val() - $('.prixAchatClass').val();
                $('.margeNumClass').val(parseFloat(MN + Number.EPSILON).toFixed(2)) ;

                if($('.TVAClass').val() != ''){
                    var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                    $('.prixTTCClass').val(parseFloat(T + Number.EPSILON).toFixed(2));
                }
            }

        }
    });
    $(document).on('change', '.prixAchatClass', function(e) {
        if(e.originalEvent){
            if($('.prixHTClass').val() != '' ){
                var MN = $('.prixHTClass').val() - $('.prixAchatClass').val();
                $('.margeNumClass').val(parseFloat(MN + Number.EPSILON).toFixed(2)) ;

                if( $('.prixAchatClass').val() == 0){
                    $('.margePourcentClass').val(100);
                }
                else {
                    var MP = ((($('.prixHTClass').val() - $('.prixAchatClass').val() )/ $('.prixAchatClass').val())) *100 ;
                    $('.margePourcentClass').val(parseFloat(MP + Number.EPSILON).toFixed(2)) ;
                }

                if($('.TVAClass').val() != ''){
                    var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                    $('.prixTTCClass').val(parseFloat(T + Number.EPSILON).toFixed(2));
              }
            }
        }
    });

    $(document).on('change', '.prixTTCClass', function(e) {
        if(e.originalEvent){
            if($('.prixAchatClass').val() != '' && $('.TVAClass').val() != ''){
                var HT = $('.prixTTCClass').val() / (1 + ( $('.TVAClass').val() /100 ));
                $('.prixHTClass').val(parseFloat(HT + Number.EPSILON).toFixed(2));

                if($('.prixAchatClass').val() == 0 ) {
                    $('.margePourcentClass').val(100);
                }
                else {
                    var MP = ((($('.prixHTClass').val() - $('.prixAchatClass').val() )/ $('.prixAchatClass').val())) *100 ;
                    $('.margePourcentClass').val(parseFloat(MP + Number.EPSILON).toFixed(2)) ;
                }

                var MN = $('.prixHTClass').val() - $('.prixAchatClass').val();
                $('.margeNumClass').val(parseFloat(MN + Number.EPSILON).toFixed(2)) ;
            }
        }
    });

    $(document).on('change', '.margeNumClass', function(e) {
        if(e.originalEvent){
            if($('.prixAchatClass').val() != '' ){
                var HT = parseFloat($('.margeNumClass').val()) +  parseFloat($('.prixAchatClass').val());
                $('.prixHTClass').val(parseFloat(HT + Number.EPSILON).toFixed(2));

                if($('.prixAchatClass').val() == 0 ) {
                    $('.margePourcentClass').val(100);
                }
                else {
                    var MP = ((($('.prixHTClass').val() - $('.prixAchatClass').val() )/ $('.prixAchatClass').val())) *100 ;
                    $('.margePourcentClass').val(parseFloat(MP + Number.EPSILON).toFixed(2)) ;
                }

                if($('.TVAClass').val() != ''){
                    var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                    $('.prixTTCClass').val(parseFloat(T + Number.EPSILON).toFixed(2));
                }
            }
        }
    });

    $(document).on('change', '.margePourcentClass', function(e) {
        if(e.originalEvent){
            if($('.prixAchatClass').val() != '' ){

                var A = parseFloat($('.prixAchatClass').val());
                var M = parseFloat($('.margePourcentClass').val());

                HT = A + A * M /100;
                $('.prixHTClass').val(parseFloat(HT + Number.EPSILON).toFixed(2));

                MN = $('.prixHTClass').val() - $('.prixAchatClass').val();
                $('.margeNumClass').val( parseFloat(MN + Number.EPSILON).toFixed(2) );
                if($('.TVAClass').val() != ''){
                    var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                    $('.prixTTCClass').val(parseFloat(T + Number.EPSILON).toFixed(2));
                }
            }
        }
    });

// Récupération des familles existantes

    var familleSet = $.parseJSON($.ajax({
        url:  'php/tableArticle/allFamilleReq.php',
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations des articles et les boutons

$(document).ready(function() {
    $('#tableArticle').DataTable( {
        data: dataSet,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42adi18n/French.json"
        },
        columns: [
            { title: "id" },
            { title: "Famille", visible: false, "searchable": false },
            { title: "Désignation" },
            { title: "Quantité" },
            { title: "Type"},
            { title: "Prix Achat €"},
            { title: "prix HT €", visible: false, "searchable": false },
            { title: "Marge Pourcent", visible: false, "searchable": false },
            { title: "Marge Num. €", visible: false, "searchable": false },
            { title: "TVA(%)"},
            { title: "Prix TTC €",
                // Résolution décimal 2 chiffres 
                render: function (data, type, row) {
                return parseFloat(data).toFixed(2);
                }
            },
            {
                'data': "id", 
                "searchable": false,
                 'render': function (data, type, row) {
                                // Btn de modification avec l'id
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



// register jQuery extension
jQuery.extend(jQuery.expr[':'], {
    focusable: function (el, index, selector) {
        return $(el).is('a, button, :input, [tabindex]');
    }
});

$(document).on('keypress', 'input,select', function (e) {
    if (e.which == 13) {
        e.preventDefault();
        // Get all focusable elements on the page
        var $canfocus = $(':focusable');
        var index = $canfocus.index(document.activeElement) + 1;
        if (index >= $canfocus.length) index = 0;
        $canfocus.eq(index).focus();
    }
});


</script>

    <body>

        <?php 
            include("menu.php");     
        ?>
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto my-5" id="page_article">
        <h3 class="mx-auto pb-5">Accueil Article</h3>
            <?php     
                if (isset($msg)) echo $msg; 
            ?>
            <button type="button" class="btn btn-primary btn-lg btn-block" id="btnCallModalAjoutArticle" data-toggle="modal" data-target="#modalAjoutArticle">
              <div class="py-1">Ajouter un article </div>
            </button>
        </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="list_article">
            <h3>Liste des articles</h3>

            <table id="tableArticle" class="display table" width="100%" />

            <!-- Modal ajout article -->
            <div class="modal fade" id="modalAjoutArticle" tabindex="-1" role="dialog" aria-labelledby="modalAjoutArticleTitle" aria-hidden="true" >
              <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title"> Ajouter un article :</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                         <form method="post" >
                            <input type='hidden'  name='action' value='addArticle' />
                            <div class="row">
                                <fieldset >
                                    <div class="form-row ">
                                        <div class="form-group col-md-12">
                                            <label for="nom">Désignation</label>
                                            <input type="text" name="designation" id="designation" class="form-control " tabindex="10" required autofocus />
                                        </div>
                                    </div>
                                    <div class="form-row ">
                                        <div class="col-md-5" >
                                            <label class="py-0"  for="famille">
                                                Famille d'article 
                                                <button type="button" class="btn btn-outline-danger btn-rounded "  data-toggle="modal" data-target="#modalAjoutFamille">
                                                    +
                                                </button>
                                            </label>
                                            <select class="form-control familleClass" name="famille" tabindex="11" id="famille">
                                                <option value="" selected disabled hidden>Choisir une famille</option>
                                                <?php 
                                                    foreach ($listFamille as $row => $famille) {
                                                        echo '<option data-attrtva="'. $famille['tva'] .'" value="'.$famille['id'] . '">'. $famille['designation'] . '</option>';
                                                    }
                                                ?>
                                            </select>

                                        </div>
                                        <div class="col-md-1"> </div>
                                        <div class="col-md-4" > 
                                            <label for="type">Type</label>
                                           <select class="form-control typeClass" name="type" tabindex="12" id="type">
                                                <option value="" selected disabled hidden>Choisir un type</option>
                                                <option value="Service">Service</option>
                                                <option value="Materiel">Materiel</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="my-3">
                                          <div class="row align-content-md-center">
                                              <div class="col-md-2">
                                                  <b>Prix Achat</b>
                                                  <input tabindex="13" type="text" name="prixAchat" id="prixAchat" class="form-control prixAchatClass" required />
                                              </div>
                                              <div class="col-md-2">
                                                 <b>P.V HT</b>
                                                 <input tabindex="14" type="text" name="prixHT" id="prixHT"  class="form-control prixHTClass"  required />
                                              </div>
                                              <div class="col-md-2">
                                                  <b >Marge(%)</b>
                                                <input tabindex="15" type="text" name="margePourcent" id="margePourcent" class="form-control margePourcentClass" required />
                                              </div>
                                              <div class="col-md-2">
                                                <b >Marge </b>
                                                <input tabindex="16" type="text" name="margeNum" id="margeNum" class="form-control margeNumClass" required />
                                              </div>
                                              <div class="col-md-2">
                                                <b >TVA (%)</b>
                                                <div class="form-control" >
                                                    <input tabindex="17" type="text" name="TVA" id="TVA" class="form-control TVAClass" hidden />
                                                    <div class="TVAvalue " ></div>
                                                </div>
                                              </div>
                                              <div class="col-md-2">
                                                  <b>Prix TTC</b>
                                                <input tabindex="18" type="text" name="prixTTC" id="prixTTC" class="form-control prixTTCClass" required />
                                              </div>
                                          </div>
                                        </div>

                                    <div class="form-row my-3">
                                        <div class="col-md-5" >
                                             <label for="adresse">Quantité Initial</label>
                                            <input type="text" name="quantite" id="quantite" class="form-control quantiteClass" tabindex="19" required />
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <div class="col-lg-3 mx-auto">
                                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " tabindex="20" id="ajouterArticleBtn" type="submit">Valider</button>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </form>
                    </div>
              </div>
            </div>
        </div>
        <!-- Fin modal ajout article -->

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
                         <form id="addFamilleForm" method="post" >
                            <input type='hidden'  name='action' value='addFamille' />
                                <fieldset >
                                    <div class="form-row ">
                                        <div class="form-group col-md-8">
                                            <label for="nom">Désignation</label>
                                            <input type="text" name="designationFamille" id="designationFamille" class="form-control " tabindex="30" required autofocus />
                                        </div>
                                        <div class="col-md-4" > 
                                            <label for="nom">TVA (%)</label>
                                            <input type="text" name="TVAFamille" id="TVAFamille" class="form-control " tabindex="31" required autofocus />
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-md-auto mx-auto">
                                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " tabindex="32" id="ajouterFamilleBtn" type="button">Valider</button>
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
