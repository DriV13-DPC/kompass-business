<!DOCTYPE html>
<!--
Script "Page Facturation"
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
 
            case 'ajoutReglement' :

                if(!empty($_POST['designationReglement'])){
                    $rs = add_methodeReglement($_POST['designationReglement']);
                    if ($rs != false){
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong> Ajout réussi !</strong> La nouvelle méthode a été ajouté.
                                    </div>';
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> L\'ajout de la nouvelle méthode a échoué.
                                </div>';
                    }
                }else{ 
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>Erreur !</strong> Aucune action spécifiée
                    </div>';
                }
                break ; 
            case 'modifReglement' : 
                if(!empty($_POST['idReg'])){
                    $rs = modifierReglementById($_POST['idReg'],$_POST['montant'],$_POST['methode'], $_POST['commentaire']);
                    if($rs != false){
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong> ' . $rs . '</strong>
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
    $('.modalModifContent').load('php/reglement/modifTypeReglement.php?id='+$(this).attr('value'),function(e){
        $('#modifModal').modal({show:true});
     });
});

$(document).on('click', '.modifAccBtn', function(){
    $('.modalModifContent').load('php/reglement/modifTypeReglementAccompte.php?id='+$(this).attr('value'),function(e){
        $('#modifModal').modal({show:true});
     });
});

$(document).on('click', '.modifAccCmdBtn', function(){
    $('.modalModifContent').load('php/reglement/modifTypeReglementAccompteCmd.php?id='+$(this).attr('value'),function(e){
        $('#modifModal').modal({show:true});
     });
});

// Récupération des information des articles, chargé dans la variable dataSet

$(document).ready(function(){
    var factureSet = $.parseJSON($.ajax({
        url:  'php/facturation/allReglement.php',
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations des articles et les boutons

$(document).ready(function() {
    $('#tableReglement').DataTable( {
        data: factureSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        order: [[ 0, "desc" ]],
        "columnDefs": [
            {
                "targets": [1],
                render: (data, type, row) => {
                    const parties = data.split('-');
                    return `${parties[2]}/${parties[1]}/${parties[0]}`;
                }
            }
        ],
        columns: [
            { title: "ID", data:'idReg'},
            { title: "Date", data:'date'  },
            { title: "N° Facture",
              "render": function(data,type, row){
                if(row['idFact'] != null ){
                    if( row['idFactureSAV'] > 0 ){
                        return '<a class="btn btn-primary" target="_blank" href="fpdf/newTemplateFacturation.php?q='+row['idFactureSAV']+'">'+'<?php echo NFAC;?>'+'-'+row['idFact']+'</a>';
                    } else if (row['idFactureIndp'] > 0 ){
                        return '<a class="btn btn-primary" target="_blank" href="fpdf/Facture_ind.php?q='+row['idFactureIndp']+'">'+'<?php echo NFAC;?>'+'-'+row['idFact']+'</a>';
                    } else if (row['idFactureCmd'] > 0 ){
                        return '<a class="btn btn-primary" target="_blank" href="fpdf/Facture_cmd.php?q='+row['idFact']+'">'+'<?php echo NFAC;?>'+'-'+row['idFact']+'</a>';
                    }
                } else if (row['idDevis'] != 0 ){
                    return '<a class="btn btn-primary" target="_blank" href="fpdf/Devis_ind.php?q=' + row['idDevis']+'">Accompte du devis '+row['idDevis']+'</a>';
                } else if (row['idBonCmd'] != 0){
                    return '<a class="btn btn-primary" target="_blank" href="fpdf/Bon de commande.php?q='+ row['idBonCmd']+'">Accompte de la commande '+row['idBonCmd']+'</a>';
                }
            }},
            { title: "Client",
              "render": function (data,type, row ) {
                            return row['nom'] + ' ' + row['prenom'];
                        }},
            { title: "Montant réglé", data:'montant',
            "render": function(data){
                return data+ ' €';
            }},
            { title: "Moyen de paiement", data:'moyen'  },
            {
                'data': "idReg",
                "searchable": false,
                 'render': function (data, type, row) {
                                if(row['idFact'] > 0 ) {
                                   return '<div style="width: 100px;"><button  type="button" class="modifBtn btn btn-outline-danger btn-rounded btn-block" value="'+ row['idReg'] +'">Modifier</button></div>';
                                } else if (row['idDevis'] > 0){
                                    return '<div style="width: 100px;"><button  type="button" class="modifAccBtn btn btn-outline-danger btn-rounded btn-block" value="'+ row['idReg'] +'">Modifier</button></div>';
                                }
                                else if (row['idBonCmd'] > 0){
                                    return '<div style="width: 100px;"><button  type="button" class="modifAccCmdBtn btn btn-outline-danger btn-rounded btn-block" value="'+ row['idReg'] +'">Modifier</button></div>';
                                }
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
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto mt-5 pb-0 mb-0" id="page_famille">

            <h3 class=" pb-3  mx-auto">Réglements<button id="addMoyen" data-toggle="modal" data-target="#ajoutModal" class=" btn btn-raised btn-primary mx-2 px-2" > <font size ="2">Ajouter un nouveau </br> mode de réglement  </font></button></h3>
                <?php     
                    if (isset($msg)) echo $msg; 
                ?>

                <div class="col-10">
                    
                </div>
                
        </div>
        <div class="row">
            <div class="page-section container-fluid col-lg-10 mx-auto" id="reglementList">
                <h3>Liste des réglements</h3>
                <table id="tableReglement" class="display table" width="100%" />
             </div>
         </div>
        <!--Modal d'ajout de reglement -->

         <div class="modal fade" id="ajoutModal" tabindex="-1" role="dialog" aria-labelledby="ajoutreglementModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document">
                <div class="modal-content modalAjoutReglement">
                    <form method="post" >
                        <div class="modal-header">
                            <h5 class="modal-title"> Ajout de mode de réglement </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <input type='hidden' name='action' value='ajoutReglement' />
                        <div class="form-row mt-2 mx-3 py-3">
                            <div class="form-group col-md-8">
                                <label for="nom">Désignation de la nouvelle méthode: </label>
                                <input type="text" name="designationReglement" id="designationReglement" class="form-control " tabindex="30" required autofocus />
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-md-auto">
                                <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-1 " tabindex="32" id="ajouterReglementBtn" type="submit">Valider</button>
                            </div>
                        </div>
                    </form>                 
                </div>
            </div>
        </div>
        <!-- Fin de modal de reglement -->

        <!--Modal de modif d'une méthode de reglement -->

         <div class="modal fade" id="modifModal" tabindex="-1" role="dialog" aria-labelledby="modifReglementModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document">
                <div class="modal-content modalModifContent">
                   <!--  Contenue Dynamique -->
                </div>
            </div>
        </div>

        <!-- Fin de modal de modif d'une méthode de reglement -->
    </body>

</html>
