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
 
            case 'modif' :
                $rs = modifDevis($_POST['dateModif'], $_POST['jsonListArticle'], $_POST['devisID'], $_POST['tarif'], $_POST['commentaire']);
                if ($rs != false){
                    $msg =  '  <div class="alert alert-success alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong> Modification du devis N°'.NDEV.'-'.$rs.' réussi !</strong>
                                </div>';
                }else{
                    //erreur
                    $msg = ' <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Erreur !</strong> La modification à échoué.
                            </div>';
                }
            
            break ;
            case 'addAccompte' :
                $rs = addAccompte( $_POST['devisId'], $_POST['accompte'], $_POST['methode']);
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
        url:  'php/devis/allDevis.php',
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations  et les boutons

$(document).ready(function() {
    $('#tableDevis').DataTable( {
        "createdRow": function( row, data, dataIndex){
            if( data['factureID'] >  0){
                $( row ).css( "background-color", "#ADEBAC" );
            }
        },
        data: devisSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        order: [],
        "columnDefs": [
            { "width": "5%", "targets": 5},
            { "width": "5%", "targets": 6 },
            {
                "targets": 0,
                "render": function(data, type, row, meta){
                    const parties = data.split('-');
                    return parties[2] + '/' + parties[1] + '/' + parties[0];
                }
            }
        ],
        columns: [
            { title: "Date", data:'date'  },
            { title: "N° Devis",
              data: 'id',
              "render": function(data,type, row){
                return '<a class="btn btn-primary" target="_blank" href="fpdf/Devis_ind.php?q='+row['id']+'">'+'<?php echo NDEV;?>'+'-'+data+'</a>';
            }},
            { title: "Client",
              "render": function (data,type, row ) {
                            return row['nom'] + ' ' + row['prenom'];
                        }},
            { title: "N° Tel", data:'tel'  },
            { title: "Adresse Mail", data:'email'  },
            { title: "Tarif", data:'tarif'  },
            { title: "Accompte", data:'accompte'  },

            {
                'data': "id",
                "searchable": false,
                 'render': function (data, type, row) {
                    if(row['factureID'] == 0){
                        if(row['sign'] ==0 ){
                          return '<div style="width:70px;"><button type="button" style="background-color: red;" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['id'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\')" >SIGNER</button><a class="btn dropdown-item" href="devisToFacture.php?id='+data+'" >Transferer</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateDevisOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><a  type="button" class="btn dropdown-item" href="modifDevis.php?id='+data+'">Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div></div>';
                        }

                         return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a class="btn dropdown-item" href="devisToFacture.php?id='+data+'" >Transferer</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateDevisOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><a  type="button" class="btn dropdown-item" href="modifDevis.php?id='+data+'">Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div></div>';
                   }
                   else if (row['factureID'] > 0){

                        if(row['sign'] ==0 ){
                          return '<div style="width:70px;"><button type="button" style="background-color: red;" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['id'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\')" >SIGNER</button><a target="_blank" class="btn dropdown-item" href="fpdf/Facture_ind.php?q='+data+'" >Voir Facture</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateDevisOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><a  type="button" class="btn dropdown-item" href="modifDevis.php?id='+data+'">Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div></div>'
                        }
                    return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a target="_blank" class="btn dropdown-item" href="fpdf/Facture_ind.php?q='+data+'" >Voir Facture</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateDevisOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><a  type="button" class="btn dropdown-item" href="modifDevis.php?id='+data+'">Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div></div>';
                   }
               }
            }
        ]});
    });
});

function addAccompteOpen(devisId, montant, accompte, header, getRow) {
    $('#devisIdV').val(devisId);
    $('#montantV').text(montant);
    $('#accompteV').text(accompte);
    $('#headerV').text(header);
    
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

function duplicateDevisOpen(devisID, nom){
    $('#duplicateDevisID').val(devisID);
    $('#nomClient').text(nom);
}

// FNC De signature

var docType = ""; // docType correspond au nom qui sera affiché sur la signature
var signatory1 = '' ;
var signatory2 = '';
var fullname = '';  
var reason = '';
var idOfSignature = 0;

function openSignature(id, nom, prenom){

  $('#signModal').modal('toggle');

  signatory1 = prenom;
  signatory2 = nom;
  fullname = prenom +" "+nom;
  idOfSignature = id;

  reason = "Devis";
  docType = "DEV_"+id;

  $('#typeSignature').val(docType);
}


function pageDependantFunction(){
    $.ajax({
        url: './php/signature/signDevis.php',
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
        <div class="page-section container-fluid col-lg-8 col-md-12 mx-auto mt-5 pb-0 mb-0" id="page_devis">
            <div class="row justify-content-center" >
                <h1>Devis</h1>
                <a class="btn " role="button" href="CreateDevis.php" style="background-color: #A0A0A0; width: 220px; color: white; font-weight: bold; font-size: 20px;height: 54px;margin-left: 20px" >
                    <div class="row align-items-center ">
                        <span  style="color: white; padding-left: 10px; margin-left: 10px">Nouveau Devis</span>
                        <img src="./img/arrow-right.png"  alt="Nouveau Devis" title="Nouveau Devis" class="img">
                    </div> 
                </a>
            </div>
                <?php     
                    if (isset($msg)) echo $msg; 
                ?>
        </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="devisList">
            <h3>Liste des Devis</h3>
            <table id="tableDevis" class="display table " width="100%" />

         </div>

     <!-- Modal accompte sur le devis -->
    <div class="modal fade" id="accompteModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
             <div class="modal-content">
                <form id="accompteForm"  method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="commentaireModalTitle">Ajouter un accompte pour <span id="headerV" style="color: black;"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                        <input hidden name="action" value="addAccompte" />
                        <input hidden name="devisId" id="devisIdV" value="" />
                        <div class="col-sm-12">
                            <h6>Ajoutez un nouveau réglement d'accompte pour ce devis :</h6>
                            <div class="ml-1 form-group row align-items-baseline">
                                <label for="accompte">Accompte </label>
                                <div class="col-3">
                                    <input style="text-align: right;" name="accompte" id="accompte" class="form-control" value="0" />
                                </div>€ 
                                <div class="col-5">
                                     <select class="form-control" name="methode" tabindex="11" id="methode" required>
                                        <?php 

                                        $listMP= $bdd->query("SELECT * FROM moyendepaiement ");
                                        $MP= $listMP->fetchAll();
                                        foreach ($MP as $row => $moyen) {
                                            if($moyen['moyen'] == 'CB'){
                                                echo '<option selected value="'.$moyen['id'] . '">'. $moyen['moyen'] . '</option>';
                                              }else {
                                                echo '<option value="'.$moyen['id'] . '">'. $moyen['moyen'] . '</option>';
                                              }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    <div class="col">
                        <div>Accompte total versé : <span id="accompteV"></span>€ </div>
                        <div>Montant Total : <span id="montantV"></span>€</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary" >Valider</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Fin modal accompte pour devis -->


    <!-- Modal de duplication de devis -->

     <div class="modal fade" id="duplicateModal" tabindex="-1" role="dialog" aria-labelledby="duplicateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document">
            <div class="modal-content">
                <form method="post" action="duplicateDevis.php" >
                  <div class="modal-header">  
                    <h5 class="modal-title">Dupliquer un devis</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                  </div>  
                  <div class="modal-body">
                    <p>Cliquez sur valider pour confirmer la duplication du devis de <bold style="font-weight: bold;" id="nomClient"></bold></p>
                    <input hidden name="action" value="duplicateDevis" />
                    <input hidden name="devisID" id="duplicateDevisID" value="" />
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                    <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="duplicateDevisBtn" type="submit">Valider</button>
                </div> 
                </form>        
            </div>
        </div>
    </div>
 </div>

<!-- Fin de duplication de devis-->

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
        sendMail(mailID,'PHPMailer/sendDevis.php', $('#mailComment').val());
    } 
</script>