<!DOCTYPE html>
<!--
Script "Accueil du site de gestion"
-->

<?php $menustatus = 0 ?>
<html style="min-height: 100%;">
    <?php 
    require ('./view/header.php') //génére header
    ?>

    <body>
        <script>


    $(document).ready(function(){

      
    var bdsavSet = $.parseJSON($.ajax({
        url:  'php/pec/bdsavGet.php',
        dataType: "json", 
        async: false
    }).responseText);
// Generation de la DataTable qui contient les informations des articles et les boutons

  $(document).ready(function() {
       $('#tablePEC').DataTable( {
          "createdRow": function( row, data, dataIndex){
                if( data['etat'] ==  'PEC'){
                    $( row ).css( "background-color", "#A0A0A0" );
                } else if ( data['etat'] == 'pret'){
                    $( row ).css( "background-color", "#228b22" );
                }
            },
          data: bdsavSet,
          "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        "pageLength": 25,
         order: [],
          columns: [
              { title: "Numéro de fiche",
                "render": function (data, type, row) {
                  if(row['etat'] == 'PEC') {
                    var timestamp = '';
                    var today = new Date();
                    var ficheDate = new Date(row['daterecup']);

                    timestamp = Math.trunc((today.getTime() - ficheDate.getTime())/(1000 * 3600 * 24));
                    switch (timestamp){
                      case 0:
                        timestamp = 'Aujourd\'hui';
                        break;
                      case 1:
                        timestamp = 'Hier';
                        break;
                      default:
                        timestamp = timestamp + ' jours ';
                    }
                    return '<b>'+'<?php echo NPEC;?>'+'-' + row['num'] + '</b><span class="badge badge-danger">'+ timestamp + '</span><div class="imgimp"><a target="_blank" href="fpdf/newTemplatePec.php?q='+row['num']+'" ><img src="./img/fiche.png" alt="fiche" title="Imprime Fiche PEC" class="img"></a><a  target="_blank" href="fpdf/etiquette.php?q='+row['num']+'" ><img src="./img/etiquette.png" alt="etiquette" title="Imprime étiquette" class="img"></a>';

                  } else if (row['etat'] == 'pret'){
                    var ficheDate = new Date(row['dateRestitution']);
                    // var timestamp = new Date(ficheDate.getTime()).toLocaleDateString("fr");
                    var timestamp = Math.trunc((new Date().getTime() - ficheDate.getTime())/(1000 * 3600 * 24));
                    switch (timestamp){
                      case 0:
                        timestamp = 'aujourd\'hui';
                        break;
                      case 1:
                        timestamp = 'hier';
                        break;
                      default:
                        timestamp = timestamp + ' jours ';
                    }
                    return '<b>'+'<?php echo NPEC;?>'+'-' + row['num'] + '</b><span class="badge badge-danger">Prêt depuis '+timestamp+'</span><div class="imgimp"><a  target="_blank" href="fpdf/newTemplateFacturation.php?q='+row['num']+'" ><img src="./img/restit.png" alt="fiche" title="Imprime Fiche Facturation" class="img"></a><a  target="_blank" href="fpdf/etiquette.php?q='+row['num']+'" ><img src="./img/etiquette.png" alt="etiquette" title="Imprime étiquette" class="img"></a>'
                  }
                  return "" ;
              }},
              { title: "Statut",
                "render": function (data, type, row) {
                  return row['etat'] ;
              }},
              { title: "Client",
                "render": function (data, type, row) {
                  return row['nom']+' '+ row['prenom']+' '+row['tel'] ;
              }},
              { title: "Machine",
                  "render": function (data, type, row) {
                  return row['marque']+" "+row['label'] +" "+ row['couleur']; ;
              }},
              { title: "Mot de Passe",
                  "render": function (data, type, row) {
                  return row['mdpwindows'] ;
              }},
              { title: "Batterie",
                  "render": function (data, type, row) {
                  return  row['bat'];
              }},
              { title: "Chargeur",
                  "render": function (data, type, row) {
                  return  row['chargeur'];
              }},
              { title: "Symptome de la machine",
                  "render": function (data, type, row) {
                  return  row['sympt'];
              }},
              { title: "Options",
                  "render": function (data, type, row) {
                    if( row['etat'] == "PEC"){

                      if(row['sign'] == 0){
                        return ' <button type="button" class="btn btn-secondary dropdown-toggle" style="background-color: red;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['num'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\', 0, 0)" >SIGNER</button><button type="button" class="btn symptomeBtn dropdown-item  " value="'+ row['num'] +'" >Modifier: Symptomes</button><div class="col-xs-6 text-left"><a class="btn dropdown-item" role="button" href="restitution.php?numsav=' + row['num']+ '">Restituer</a></div><div class="col-xs-6 text-left"><button class="btn clotureBtn dropdown-item" value="'+ row['num'] +'" role="button" >Cloturer</button><button  class="btn dropdown-item" onclick="openValid('+row['num']+',1)" >Mail PEC</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div></div>';
                      }
                      return ' <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button type="button" class="btn symptomeBtn dropdown-item  " value="'+ row['num'] +'" >Modifier: Symptomes</button><div class="col-xs-6 text-left"><a class="btn dropdown-item" role="button" href="restitution.php?numsav=' + row['num']+ '">Restituer</a></div><div class="col-xs-6 text-left"><button class="btn clotureBtn dropdown-item" value="'+ row['num'] +'" role="button" >Cloturer</button><button  class="btn dropdown-item" onclick="openValid('+row['num']+',1)" >Mail PEC</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div></div>';
                    }
                    else if ( row['etat'] == 'pret') {
                      if(row['signRestitution'] == 0){
                        return ' <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" style="background-color: red;" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['num'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\', 1, '+ row['idFacture'] +')" >SIGNER</button><a type="button" class="btn gotoFactureBtn dropdown-item" href="facturation.php?id='+row['idFacture']+'" >Voir la facture</a><button type="button" class="btn commentaireBtn dropdown-item" value="'+ row['num'] +'" >Modifier : Commentaire</button><div class="col-xs-6 text-left"><a class="btn dropdown-item" role="button" href="newrestitution.php?numsav=' + row['num']+ '">Rendre</a></div><div class="col-xs-6 text-left"><button class="btn clotureBtn dropdown-item" value="'+ row['num'] +'" role="button" >Cloturer</button><button  class="btn dropdown-item" onclick="openValid('+row['num']+',2)" >Mail Facture</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div></div>';
                      }

                       return ' <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a type="button" class="btn gotoFactureBtn dropdown-item" href="facturation.php?id='+row['idFacture']+'" >Voir la facture</a><button type="button" class="btn commentaireBtn dropdown-item" value="'+ row['num'] +'" >Modifier : Commentaire</button><div class="col-xs-6 text-left"><a class="btn dropdown-item" role="button" href="newrestitution.php?numsav=' + row['num']+ '">Rendre</a></div><div class="col-xs-6 text-left"><button class="btn clotureBtn dropdown-item" value="'+ row['num'] +'" role="button" >Cloturer</button><button  class="btn dropdown-item" onclick="openValid('+row['num']+',2)" >Mail Facture</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div></div>';
                    }
                  return  '';
              }}
          ]});
      });
      
      $('#pecCheckBox').click(function() {
        if(this.checked) {
          if($('#pretCheckBox').is(":checked")){
            $('#pretCheckBox').prop('checked', false);
          }
          $('#tablePEC').DataTable().columns(1).search('PEC').draw();
        }
        else {
          if (!$('#pretCheckBox').is(":checked")){
            $('#tablePEC').DataTable().columns(1).search('').draw();
          }
        } 
      });

      $('#pretCheckBox').click(function() {
        if(this.checked) {
          if($('#pecCheckBox').is(":checked")){
            $('#pecCheckBox').prop('checked', false);
          }
          $('#tablePEC').DataTable().columns(1).search('pret').draw();
        }

        else {
          if(!$('#pecCheckBox').is(":checked")){
            $('#tablePEC').DataTable().columns(1).search('').draw();
          }
        }

      }); 

  });

$(document).on('click', '.symptomeBtn', function(){
    $('.dynamicSymptome').load('php/pec/modifSympt.php?id='+$(this).attr('value'),function(e){
        $('#symtomeModal').modal({show:true});
     });
});

$(document).on('click', '.commentaireBtn', function(){
    $('.dynamicCommentaire').load('php/pec/modifComm.php?id='+$(this).attr('value'),function(e){
        $('#commentaireModal').modal({show:true});
     });
});

$(document).on('click', '.clotureBtn', function(){
    $('.dynamicCloture').load('php/pec/clotureAlert.php?id='+$(this).attr('value'),function(e){
        $('#clotureModal').modal({show:true});
     });
});


// SCRIPT DE SIGNATURE -------------------------------------------------------------

var docType = ""; // docType correspond au nom qui sera affiché sur la signature
var signatory1 = '' ;
var signatory2 = '';
var fullname = '';  
var reason = '';
var idOfSignature = 0;
var urlOfSignatureTypeUpdate ='';

function openSignature(id, nom, prenom, mode, idFacture){

  $('#signModal').modal('toggle');

  signatory1 = prenom;
  signatory2 = nom;
  fullname = prenom +" "+nom;
  idOfSignature = id;

  if (mode == 0){
    reason = "Fiche de prise en charge";
    docType = "PEC_"+id;
    urlOfSignatureTypeUpdate = './php/signature/signPrise.php';
  } else if (mode == 1){
    reason = "Facture de restitution";
    docType = "KOM_"+idFacture;
    urlOfSignatureTypeUpdate = './php/signature/signFactureRestitution.php';
  }
  $('#typeSignature').val(docType);
}
function pageDependantFunction(){
    $.ajax({
        url: urlOfSignatureTypeUpdate,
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

        <?php include("menu.php"); ?>
        <!-- génére menu-->



        <div class="page-section container-fluid col-lg-11 mx-auto my-5">

            <h3>Liste des machine pris en charges non restitués</h3>
            <table id="tablePEC" class="datatable table" width="100%" />
            <?php
 
            require_once('./config/conx.php');

            $bdd = conx_bdd();

            // New 03/06/2020: Condition pour rafraichir la page et lancer l'appel de modification d'un commentaire

            if(isset($_POST['id'])){
                if(strlen($_POST['newCommentTech'])>0){
                    $req = $bdd->prepare('UPDATE bdsav SET avisvend= :newAvis WHERE num = :num_bdSav');
                    $req->execute(array(
                        'newAvis' => $_POST['newCommentTech'],
                        'num_bdSav' => $_POST['id']
                        ));
                }
                else if (strlen($_POST['newSympt'])>0) {
                    $req = $bdd->prepare('UPDATE bdsav SET sympt = :newSympt WHERE num = :num_bdSav');
                    $req->execute(array(
                    'newSympt' => $_POST['newSympt'],
                    'num_bdSav' => $_POST['id']
                    ));
                }
                
            }
            // Fin de l'uptdate

            $result = $bdd->query('SELECT * FROM bdsav b left outer join clients c  on b.numcli = c.numcli WHERE etat = "PEC" OR etat = "pret" ');

            ?>
            <br>

            <div>
                <center class="row justify-content-center">
                    <div class="mx2"><input class="mx-1"  type="checkbox" name="type" id="pecCheckBox">PEC</div>
                    <div class="mx-3"><input class="mx-1 "  type="checkbox" name="type" id="pretCheckBox">PRET</div>
                </center>
            </div>

        <!--Modal de Changement Symtome -->

             <div class="modal fade" id="symtomeModal" tabindex="-1" role="dialog" aria-labelledby="symtomeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered " role="document">
                    <div class="modal-content dynamicSymptome">
                            <!-- Contenus dynamique -->                        
                    </div>
                </div>
            </div>
         </div>

            <!-- Fin de modal de Changement Symtome -->



            <!--Modal de Changement de Commentaire Technicien -->

             <div class="modal fade" id="commentaireModal" tabindex="-1" role="dialog" aria-labelledby="commentaireModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered " role="document">
                    <div class="modal-content dynamicCommentaire">
                            <!-- Contenus dynamique -->                        
                    </div>
                </div>
            </div>
         </div>

            <!-- Fin de modal de Commentaire Technicien -->


            <!--Modal de cloture -->

             <div class="modal fade" id="clotureModal" tabindex="-1" role="dialog" aria-labelledby="clotureModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered " role="document">
                    <div class="modal-content dynamicCloture">
                            <!-- Contenus dynamique -->                        
                    </div>
                </div>
            </div>
         </div>
            <!-- Fin de modal de cloture -->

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

<script >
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
    $('#mailComment').val('');
} 

function confirmMail(){
    $('#sendModal').modal('toggle');
    if(mailMode == 1){
        sendMail(mailID,'PHPMailer/sendPEC.php', $('#mailComment').val());
    } else if (mailMode == 2){
        sendMail(mailID,'PHPMailer/sendFacturePEC.php', $('#mailComment').val());
    }

}
</script>