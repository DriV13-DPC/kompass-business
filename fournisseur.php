<!DOCTYPE html>
<!--
Script "Page Fournisseur"
-->

<?php $menustatus = 11; 

?>
<html>


    <?php require ('./view/header.php');
 
    require_once('./config/conx.php');

    $bdd = conx_bdd();
    
    $result = $bdd->query('SELECT * FROM famille');
    $listFamille = $result->fetchAll();

    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {

            case 'modif' : 
                if (isset( $_POST['id'] ) ){
                    $rs5 = modifFournisseur( $_POST['id'], $_POST['societe'],$_POST['tel'],$_POST['adresse'],$_POST['cp'],$_POST['ville'],$_POST['email']);

                    if ($rs5 != false){
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>Modification réussi !</strong> La société <strong>'. $rs5 .'</strong> a bien été mise a jour.
                                    </div>';
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> Le fournisseur n\'a pas été mise a jour.
                                </div>';
                    }
                }
                break ;
                case 'addFournisseur' : 
                if (isset( $_POST['societe'] ) ){
                    $rs5 = addFournisseur($_POST['societe'],$_POST['tel'],$_POST['adresse'],$_POST['cp'],$_POST['ville'],$_POST['email']);

                    if ($rs5 != false){
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>Ajout réussi !</strong> La société <strong>'.$rs5.'</strong> a bien été ajouté.
                                    </div>';
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> Le fournisseur n\'a pas été ajouté.
                                </div>';
                    }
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
    $('.dynamicModifModal').load('php/fournisseur/modifFournisseur.php?id='+$(this).attr('value'),function(e){
        $('#modalModification').modal({show:true});
     });
});


// Récupération des information des articles, chargé dans la variable dataSet

$(document).ready(function(){
    var familleSet = $.parseJSON($.ajax({
        url:  'php/fournisseur/allFournisseur.php',
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations des articles et les boutons

$(document).ready(function() {
    $('#tableFournisseur').DataTable( {
        data: familleSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        columns: [
            { title: "Id" },
            { title: "Societe", 'data': "societe" },
            { title: "Téléphone", 'data': "tel"},
            { title: "Adresse", 'data': "adresse"},
            { title: "Code postal", 'data': "cp"},
            { title: "Ville", 'data': "ville"},
            { title: "Email", 'data': "email"},
            { title: "Solde dû", 'data': "soldeTotal",
                 'render': function (data, type, row) {
                    return data + ' €';
                 }

             },
            {
                'data': "id",
                "searchable": false,
                 'render': function (data, type, row) {
                       return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:115px;">Menu</button><div class="dropdown-menu dropdown-menu-right"><a  class="btn dropdown-item" href="fournisseurInfo.php?id='+data+'" >Détails</a><button type="button" class="btn dropdown-item modifBtn" value="'+ data +'">Modifier</button></div>'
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
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto my-5" id="page_fournisseur">

        <h3 class="mx-auto pb-5">Fournisseurs</h3>
            <?php     
                if (isset($msg)) echo $msg; 
            ?>
            <button type="button" class="btn btn-primary btn-lg btn-block"  data-toggle="modal" data-target="#modalAjoutFournisseur">
              <div class="py-1">Ajouter un fournisseur</div>
            </button>
        </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="famille_list">
            <h3>Liste des fournisseurs</h3>
            <table id="tableFournisseur" class="display table" width="100%" />

        <!-- Modal ajout de fournisseur -->
        <div class="modal fade" id="modalAjoutFournisseur" tabindex="-1" role="dialog" aria-labelledby="modalAjoutFournisseurLabel" aria-hidden="true" >
              <div class="modal-dialog modal-md modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title"> Nouveau fournisseur :</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                         <form method="post" >
                            <fieldset>
                                <input type='hidden' name='action' value='addFournisseur' />
                                <div class="form-row">
                                    <div class="col-8">
                                        <label for="societe">Societe</label>
                                        <input type="text" name="societe" id="societe" class="form-control" required/>
                                    </div>
                                    <div class="col-4">
                                        <label for="tel">Téléphone</label>
                                        <input class="form-control" type="text" name="tel" placeholder="069----" required/>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <label for="adresse">Adresse</label>
                                    <input class="form-control" type="text" name="adresse" required/>
                                </div>
                                <div class="form-row">
                                    <div class="col-4">
                                        <label for="cp">Code postal</label>
                                        <input class="form-control" type="text" name="cp" placeholder="974--" required/>
                                    </div>
                                    <div class="col-4">
                                        <label for="ville">Ville</label>
                                        <input class="form-control" type="text" name="ville" required />
                                    </div>
                                </div>
                                <div class="form-row " style="margin-bottom: 20px">
                                    <label for="adresse">Email</label>
                                    <input class="form-control " type="text" name="email" placeholder="aaa@bbb.com" required/>
                                </div>
                            </fieldset>
                            <div class="modal-footer" style="padding-top: 4px; padding-bottom: 4px;">
                                <div class="col-md-auto">
                                    <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-1 " tabindex="32" id="ajouterFournisseurBtn" type="submit">Valider</button>
                                </div>
                            </div>
                        </form>
                    </div>
              </div>
            </div>
        </div>
        <!-- Fin ajout de fournisseur -->

         <!-- Modal de modification -->

            <div class="modal " id="modalModification" tabindex="-1" role="dialog" aria-labelledby="modalModificationLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
                        <div class="modal-content dynamicModifModal">
  
                        </div>
                    </div>
                </div>

            <!-- Fin de modal de modification -->
    </body>

</html>
