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
    
    if( isset($_GET['id'])){
        echo '<script>var filterFactureId = '.$_GET['id'].'</script>';
    }else{
        echo '<script>var filterFactureId = -1 </script>';
    }

    if( isset($_GET['reg'])){
        echo '<script>var filterByNonPaye = 1</script>';
    }else{
        echo '<script>var filterByNonPaye = -1 </script>';
    }

    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {
 
            case 'reglerFacture' :

                if(!empty($_POST['methode']) && !empty($_POST['montant']) && !empty($_POST['montant'])){
                    $rs = reglerFacture($_POST['methode'], $_POST['montant'], $_POST['id'], $_POST['commentaire']);
                    if ($rs != false){
                        
                        echo "<meta http-equiv='refresh' content='0'>";
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong> Réglement réussi !</strong> Un montant de '. $rs .'.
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
                $rs = modifFacture($_POST['dateRestitution'], $_POST['jsonListArticle'], $_POST['idBdsav'], $_POST['tarif'], $_POST['soldeDu'], $_POST['idFactureIndp']);
                $modifCommentaireReq = modifFactureComment($_POST['idBdsav'], $_POST['commentaire'], $_POST['idFactureIndp']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> Modification de la Facture '.NFAC.'-'.$rs.' réussi !</strong>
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
    $('.dynamicReglerModal').load('php/facturation/reglerFacture.php?id='+$(this).attr('value'),function(e){
        $('#reglerModal').modal({show:true});
     });
});

// Récupération des information des factures, chargé dans la variable dataSet

$(document).ready(function(){
    var factureSet = $.parseJSON($.ajax({
        url:  'php/facturation/allFacture.php',
        dataType: "json", 
        async: false
    }).responseText);


// Filtre Custom
$.fn.dataTable.ext.search.push(
    function( settings, data, dataIndex ) {
        var solde = parseFloat( data[6] ) || 0;
 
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

// Generation de la DataTable qui contient les informations des factures et les boutons

$(document).ready(function() {

    $.getJSON("php/stat/ChiffreAffaireBtn.php", changeHeaderInfo);
    $.getJSON("php/stat/BeneficeBtn.php", changeHeaderInfo2);

   $table =  $('#tableFactures').DataTable( {

        "createdRow": function( row, data, dataIndex){
            if( data['solde'] ==  0){
                $( row ).css( "background-color", "#ADEBAC" );
            }
        },
        data: factureSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        "pageLength": 50,
        order: [[ 1, "desc" ]],
        "columnDefs": [
            { "width": "8%", "targets": 0 },
            { "width": "13%", "targets": 1 },
            { "width": "5%", "targets": 6 },
            { "width": "8%", "targets": 7 }
        ],
        columns: [
            { title: "Date", data:'date'  },
            { title: "N° Facture",
              data: 'id',
              "render": function(data,type, row){
                if( row['idbdsav'] > 0 ){
                    return '<a class="btn btn-primary" target="_blank" href="fpdf/newTemplateFacturation.php?q='+row['num']+'">'+'<?php echo NFAC;?>'+'-'+data+'</a>';
                } else if (row['idFactureIndp'] > 0 ){
                    return '<a class="btn btn-primary" target="_blank" href="fpdf/Facture_ind.php?q='+row['idFactureIndp']+'">'+'<?php echo NFAC;?>'+'-'+data+'</a>';
                } else if (row['idCommande'] > 0 ){
                    return '<a class="btn btn-primary" target="_blank" href="fpdf/Facture_cmd.php?q='+data+'">'+'<?php echo NFAC;?>'+'-'+data+'</a>';
                }
            }},
            { title: "Client",
              "render": function (data,type, row ) {
                            return row['nom'] + ' ' + row['prenom'];
                        }},
            { title: "N° Tel", data:'tel'  },
            { title: "Adresse Mail", data:'email'  },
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

                        if(row['idbdsav'] > 0){
                            if(row['signRestitution'] ==0 ){
                                return '<div style="width:130px;"><button type="button" style="background-color: red;" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:130px;">Menu PEC</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['idbdsav'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\','+ data +')" >SIGNER</button><button  type="button" class="regBtn btn dropdown-item" value="'+ data +'">Régler</button><a class="btn dropdown-item " href="modificationFacture.php?id='+data+'"  >Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['idbdsav']+',1)" >Mail Facture PEC</button></div>';
                            }
                           return '<div style="width:130px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:130px;">Menu PEC</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="regBtn btn dropdown-item" value="'+ data +'">Régler</button><a class="btn dropdown-item " href="modificationFacture.php?id='+data+'"  >Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['idbdsav']+',1)" >Mail Facture PEC</button></div>';


                           }else if (row['idFactureIndp'] > 0){
                                return '<div style="width:130px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:130px;">Menu</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="regBtn btn dropdown-item" value="'+ data +'">Régler</button><button  type="button" class="duplicateBtn btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateFactureOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><button type="button" class="exportBtn btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#factureToDevisModal" onclick="factureToDevis('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Exporter en Devis</button><a  class="btn dropdown-item" href="modificationFacture.php?id='+data+'" >Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['idFactureIndp']+',2)" >Mail Facture</button></div>';
                            } 

                            else if (row['idCommande'] > 0 ){
                                return '<div style="width:130px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:130px;">Menu de cmd</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="regBtn btn dropdown-item" value="'+ data +'">Régler</button><a class="btn dropdown-item" target="_blank" href="fpdf/Bon de commande effectue.php?q='+row['idCommande']+'">Voir fiche de commande</a><button  class="btn dropdown-item" onclick="openValid('+row['id']+',3)" >Mail Facture</button></div>';
                            }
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
    var nfac = '<?php echo NFAC;?>';
    if ( filterFactureId > 0){
        $table.search( nfac+'-'+filterFactureId ).draw();
    }
    if ( filterByNonPaye > 0){
        $('#soldeNot0Box').prop('checked', true);
        $('#solde0Box').prop('checked', false);
       $table.draw();
    }
    });
});


function changeHeaderInfo(data){
    $('#J1').text(parseFloat(data[0][0]).toFixed(2) +' €');
    $('#H1').text(parseFloat(data[1][0]).toFixed(2)+' €');
    $('#M1').text(parseFloat(data[2][0]).toFixed(2)+' €');
    $('#A1').text(parseFloat(data[3][0]).toFixed(2)+' €');
}
function changeHeaderInfo2(data){
    $('#J2').text(parseFloat(data[0][0]).toFixed(2) +' €');
    $('#H2').text(parseFloat(data[1][0]).toFixed(2)+' €');
    $('#M2').text(parseFloat(data[2][0]).toFixed(2)+' €');
    $('#A2').text(parseFloat(data[3][0]).toFixed(2)+' €');
}

function duplicateFactureOpen(factureID, nom){
    $('#duplicateFactureId').val(factureID);
    $('#nomClient').text(nom);
}

function factureToDevis(factureID, nom){
    $('#exportToDevisId').val(factureID);
    $('#nomClientExport').text(nom);
}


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
var mailMode =-1;

function openValid(id, mode){
    mailID = id;
    mailMode = mode;
    $('#sendModal').modal('toggle');
} 

function confirmMail(){
    $('#sendModal').modal('toggle');
    if(mailMode == 1){
        sendMail(mailID,'PHPMailer/sendFacturePEC.php', $('#mailComment').val());
    } else if (mailMode == 2){
        sendMail(mailID,'PHPMailer/sendFactureInd.php', $('#mailComment').val());
    } else if (mailMode == 3){
        sendMail(mailID, 'PHPMailer/sendFactureCmd.php', $('mailComment').val());
    }

}

// FNC De signature

var docType = ""; // docType correspond au nom qui sera affiché sur la signature
var signatory1 = '' ;
var signatory2 = '';
var fullname = '';  
var reason = '';
var idOfSignature = 0;

function openSignature(id, nom, prenom, idFacture){

  $('#signModal').modal('toggle');

  signatory1 = prenom;
  signatory2 = nom;
  fullname = prenom +" "+nom;
  idOfSignature = id;

  reason = "Facture de restitution";
  docType = "KOM_"+idFacture;

  $('#typeSignature').val(docType);
}


function pageDependantFunction(){
    $.ajax({
        url: './php/signature/signFactureRestitution.php',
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

    <body>

        <?php 
            include("menu.php");     
        ?>
        <div style="padding-top: 125px" id="page_facturation">

            <div class="row" >
                <div class="col-3 offset-1">
                    <strong>Chiffre d'affaire</strong>
                    <ul >
                        <li >Journalier <span id="J1"></span></li>
                        <li>Hebdomadaire <span id="H1"></span></li>
                        <li>Mensuel <span id="M1"></span></li>
                        <li>Annuels <span id="A1"></span></li>
                    </ul>  
                </div> 
                <div class="col-4">
                    <div class="row">
                        <h1 class="pb-5" >Facturation</h1>
                        <a class="btn " role="button" href="CreateFacture.php" style="background-color: #A0A0A0; width: 220px; color: white; font-weight: bold; font-size: 20px;height: 54px;margin-left: 20px" >
                            <div class="row align-items-center ">
                                <span  style="color: white; padding-left: 10px; margin-left: 10px">Nouvelle Facture</span>
                                <img src="./img/arrow-right.png"  alt="Nouvelle Facture" title="Nouvelle Facture" class="img">
                            </div> 
                        </a>
                    </div>
                    <div>
                        <center class="row ml-5">
                            <div class="mx2"><input class="mx-1 "  type="checkbox" name="type" id="solde0Box">Déjà payé</div>
                            <div class="mx-3"><input class="mx-1 "  type="checkbox" name="type" id="soldeNot0Box">Avec solde à payer</div>
                        </center>
                    </div>
                </div>

                <div class="col-3 ">
                    <strong>Bénéfices</strong>
                    <ul >
                        <li >Journalier <span id="J2"></span></li>
                        <li>Hebdomadaire <span id="H2"></span></li>
                        <li>Mensuel <span id="M2"></span></li>
                        <li>Annuels <span id="A2"></span></li>
                    </ul>  
                </div> 
            </div>
                <?php     
                    if (isset($msg)) echo $msg; 
                ?>
        </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="facturationList">
            
            
            <h3>Liste des Factures</h3>
            <table id="tableFactures" class="display table " width="100%" />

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

        <!-- Modal de duplication de facture -->

         <div class="modal fade" id="duplicateModal" tabindex="-1" role="dialog" aria-labelledby="duplicateModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document">
                <div class="modal-content">
                    <form method="post" action="duplicateFacture.php" >
                      <div class="modal-header">  
                        <h5 class="modal-title">Dupliquer une facture</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                      </div>  
                      <div class="modal-body">
                        <p>Cliquez sur valider pour confirmer la duplication de la facture de <bold style="font-weight: bold;" id="nomClient"></bold></p>
                        <input hidden name="action" value="duplicateFacture" />
                        <input hidden name="idFacture" id="duplicateFactureId" value="" />
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                        <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="duplicateFactureBtn" type="submit">Valider</button>
                    </div> 
                    </form>        
                </div>
            </div>
        </div>
     </div>

        <!-- Fin de duplication de facture-->

<!-- Modal d'export de facture vers devis -->

         <div class="modal fade" id="factureToDevisModal" tabindex="-1" role="dialog" aria-labelledby="factureToDevisModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document">
                <div class="modal-content">
                    <form method="post" action="factureToDevis.php" >
                      <div class="modal-header">  
                        <h5 class="modal-title">Exporter les information de la facture vers un devis</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                      </div>  
                      <div class="modal-body">
                        <p>Cliquez sur valider pour exporter les information de la facture de <bold style="font-weight: bold;" id="nomClientExport"></bold> vers un devis</p>
                        <input hidden name="action" value="exportToDevis" />
                        <input hidden name="idFacture" id="exportToDevisId" value="" />
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                        <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="exportToDevisBtn" type="submit">Valider</button>
                    </div> 
                    </form>        
                </div>
            </div>
        </div>
     </div>

        <!-- Fin d'export de facture vers devis -->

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
