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

    $societeReq = $bdd->query('SELECT * FROM fournisseur WHERE id = '.$_GET['id']);
    $societeData = $societeReq->fetch();

    $getLastDate = $bdd->query('SELECT MAX(date) FROM factureachat WHERE societeID ='.$societeData['id']);
    $lastFactureDate = $getLastDate->fetch();

    echo '<script>var societeID = '. $_GET['id'].'</script>';


    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {
 
            case 'reglerFacture' :

                if(!empty($_POST['methode']) && !empty($_POST['montant']) && !empty($_POST['montant'])){
                    $rs = reglerFactureAchat($_POST['methode'], $_POST['montant'], $_POST['id'], $_POST['commentaire']);
                    if ($rs != false){
                        
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong> Réglement réussi !</strong> Pour un montant de '. $rs .'.
                                    </div>';
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> Le reglement de facture à échoué.
                                </div>';
                    }
                }else{ 
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>Erreur !</strong> Veuillez séléctionner tout les champs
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
    $societeReq = $bdd->query('SELECT * FROM fournisseur WHERE id = '.$_GET['id']);
    $societeData = $societeReq->fetch();

    ?>
<script type="text/javascript">

// Gestion des bouton d'action


$(document).on('click', '.regBtn', function(){
    $('.dynamicReglerModal').load('php/factureAchat/reglerFactureAchat.php?id='+$(this).attr('value'),function(e){
        $('#reglerModal').modal({show:true});
     });
});


// Récupération des information des articles, chargé dans la variable dataSet
$(document).ready(function(){
    var factureSet = $.parseJSON($.ajax({
        url:  'php/factureAchat/allFactureFournisseur.php',
        type : 'POST',
        data : {id: societeID},
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations des factures et les boutons

$(document).ready(function() {
    
    $table = $('#tableFacture').DataTable( {

        "createdRow": function( row, data, dataIndex){
            if( data['solde'] ==  0){
                $( row ).css( "background-color", "#ADEBAC" );
            }
        },
        data: factureSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        order: [[ 1, "desc" ]],
        "columnDefs": [
            { "width": "5%", "targets": 3 },
            { "width": "5%", "targets": 4 },
            { "width": "5%", "targets": 5 },
            {
                "targets": 0,
                "render": function ( data, type, row ) {
                    const parties = data.split('-');
                    return  parties[2] + '/' + parties[1] + '/' + parties[0];
                }
            }
        ],
        columns: [
            { title: "Date", data:'date'  },
            { title: "N° Facture", data: 'id',
              "render": function (data,type, row ) {
                            return '<a target="_blank" href="fpdf/FactureAchat.php?q='+row['id']+'">'+data+'</a>';
                        }},
            { title: "Commentaire", data:'commentaire'  },
            { title: "Montant initial", data:'montant',
            "render": function(data){
                return '<div style="width:115px;">' +data+ ' €</div>';
            }},
            { title: "Solde dû", data:'solde',
            "render": function(data){
                return '<div style="width:115px;">' +data+ ' €</div>';
            }},
            {
                'data': "id", 
                "searchable": false,
                 'render': function (data, type, row) {

                    return '<div style="width:115px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:115px;">Menu</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="regBtn btn dropdown-item" value="'+ data +'">Régler</button><a  class="btn dropdown-item" href="modificationFactureAchat.php?id='+data+'" >Modifier</a></div>';
               }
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

// Filtre custom

$.fn.dataTable.ext.search.push(
    function( settings, data, dataIndex ) {
        var solde = parseFloat( data[4] ) || 0;
 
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

</script>

    <body>

        <?php 
            include("menu.php");     
        ?>
        <div class=" container-fluid col-lg-8 col-md-11 mt-5" style="padding-top: 50px" id="page_fournisseur">
            <div class="row ">
                <h3 class="mx-auto"> 
                    <a class="btn " role="button" href="fournisseur.php" style="background-color: #A0A0A0; width: 120px; color: white; font-weight: bold; font-size: 20px; margin-right: 35px" ><div class="row align-items-center "> <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img"> <span  style="color: white; padding-left: 10px;">Retour</span> </div> 
                    </a> <?php echo $societeData['societe']; ?>
                </h3>
             </div>
            <?php     
                if (isset($msg)) echo $msg; 
            ?>
        </div>
        <div class="row ml-5" style="padding-top: 30px; " >
            <div class="col-3 ml-5 mr-n5">
                <h4> Information du fournisseur: </h4>
                <hr />
                <h5 style="text-decoration: underline;"> Contact :</h5>
                <b>Téléphone : </b> <?php echo $societeData['tel']; ?><br/>
                <b>Email : </b> <?php echo $societeData['email']; ?><br/>
                <hr />
                <h5 style="text-decoration: underline;"> Adresse :</h5>
                <b>Adresse : </b> <?php echo $societeData['adresse']; ?><br/>
                <b>Code postal : </b> <?php echo $societeData['cp']; ?><br/>
                <b>Ville : </b> <?php echo $societeData['ville']; ?>
            </div>

            <div class="col-1"></div>

            <div class="col-2">
                <h4>Informations facture :</h4>
                <hr />
                <b>Solde dû total : </b> <?php echo $societeData['soldeTotal']; ?> €<br/>
                <hr />
                <b>Date de la dernière facture : </b> <?php  if($lastFactureDate[0] != null){
                                                                echo date("d/m/Y", strtotime($lastFactureDate[0]));}
                                                            else {
                                                                echo 'Aucune facture n\'existe pour ce fournisseur';
                                                            }  ?><br/>

            </div>

       </div>
            
        <div class="row justify-content-center mt-5">
            <div class="col-10">
                <h3>Factures :</h3>
            <div>
                <center class="row justify-content-center">
                    <div class="mx2"><input class="mx-1 "  type="checkbox" name="type" id="solde0Box">Déjà payé</div>
                    <div class="mx-3"><input class="mx-1 "  type="checkbox" name="type" id="soldeNot0Box">Avec solde à payer</div>
                </center>
            </div>
            </div>
        </div>
        <div class="row justify-content-center" id="factureList">
            <div class="col-10 py-3">
                <table id="tableFacture" class="display table " style=" border: 2px solid black;border-radius: 5px;" />
            </div>
        </div>


     <!-- Modal de modification -->

        <div class="modal " id="modalModification" tabindex="-1" role="dialog" aria-labelledby="modalModificationLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
                    <div class="modal-content dynamicModifModal">

                    </div>
                </div>
            </div>

        <!-- Fin de modal de modification -->

        <!--Modal de reglement -->

             <div class="modal fade" id="reglerModal" tabindex="-1" role="dialog" aria-labelledby="reglerModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered " role="document">
                    <div class="modal-content dynamicReglerModal">
                            <!-- Contenus dynamique -->                        
                    </div>
                </div>
            </div>
         </div>

        <!-- Fin de modal de reglement -->
    </body>

</html>
