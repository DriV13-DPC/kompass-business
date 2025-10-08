<!DOCTYPE html>
<!--
Script "Page facture d'achat"
-->

<?php $menustatus = 12; 

?>
<html>


    <?php require ('./view/header.php');
 
    require_once('./config/conx.php');

    $bdd = conx_bdd();

    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {
 
            case 'reglerFacture' :

                if(!empty($_POST['methode']) && !empty($_POST['montant']) && !empty($_POST['montant'])){
                    $rs = reglerFactureAchat($_POST['methode'], $_POST['montant'], $_POST['id'], $_POST['commentaire']);
                    if ($rs != false){
                        
                        echo "<meta http-equiv='refresh' content='0'>";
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

            case 'modif' :
                $rs = modifFactureAchat($_POST['jsonListArticle'], $_POST['idFactureAchat'], $_POST['tarif'], $_POST['soldeDu']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> Modification de la Facture d\'achat N°'.$rs.' réussi !</strong>
                                </div>';
                }else{
                    //erreur
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Erreur !</strong> La modification a échoué.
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

// Gestion des bouton d'action


$(document).on('click', '.regBtn', function(){
    $('.dynamicReglerModal').load('php/factureAchat/reglerFactureAchat.php?id='+$(this).attr('value'),function(e){
        $('#reglerModal').modal({show:true});
     });
});

// Filtre custom

$.fn.dataTable.ext.search.push(
    function( settings, data, dataIndex ) {
        var solde = parseFloat( data[7] ) || 0;
 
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

// Récupération des information des factures, chargé dans la variable dataSet

$(document).ready(function(){
    var factureSet = $.parseJSON($.ajax({
        url:  'php/factureAchat/allFactureAchat.php',
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations des factures et les boutons

$(document).ready(function() {
    
    $table = $('#tableFactureAchat').DataTable( {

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
        "pageLength": 25,
        "columnDefs": [
            { "width": "5%", "targets": 6 },
            { "width": "5%", "targets": 7 },
            { "width": "5%", "targets": 8 },
            {
                "targets": 0,
                render: (data, type, row, meta) => {
                    const parties = data.split('-');
                    return `${parties[2]}/${parties[1]}/${parties[0]}`;
                }
            }
        ],
        columns: [
            { title: "Date", data:'date'  },
            { title: "N° Facture", data: 'id',
              "render": function (data,type, row ) {
                            return '<a class="btn btn-primary" target="_blank" href="fpdf/FactureAchat.php?q='+row['id']+'">'+data+'</a>';
                        }},
            { title: "Fournisseur",
              "render": function (data,type, row ) {
                            return row['societe'];
                        }},
            { title: "N° Tel", data:'tel'  },
            { title: "Adresse Mail", data:'email'  },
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
    });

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


</script>

    <body>

        <?php 
            include("menu.php");     
        ?>
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto mt-5 pb-0 mb-0" id="page_FactureAchat">

            <div class="row justify-content-center" > 
                <h1 class="pb-5" >Factures d'Achats</h1>
                <a class="btn " role="button" href="CreateFactureAchat.php" style="background-color: #A0A0A0; width: 220px; color: white; font-weight: bold; font-size: 20px;height: 54px;margin-left: 20px" >
                    <div class="row align-items-center ">
                        <span  style="color: white; padding-left: 10px; margin-left: 10px">Nouvelle Facture</span>
                        <img src="./img/arrow-right.png"  alt="Nouvelle Facture d'Achat" title="Nouvelle Facture d'Achat" class="img">
                    </div> 
                </a>
            </div>
                <?php     
                    if (isset($msg)) echo $msg; 
                ?>
        </div>

            <div>
                <center class="row justify-content-center">
                    <div class="mx2"><input class="mx-1 "  type="checkbox" name="type" id="solde0Box">Déjà payé</div>
                    <div class="mx-3"><input class="mx-1 "  type="checkbox" name="type" id="soldeNot0Box">Avec solde à payer</div>
                </center>
            </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="facturationList">
            
            
            <h3>Liste des Factures</h3>
            <table id="tableFactureAchat" class="display table " width="100%" />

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
