<!DOCTYPE html>
<!--
Script "Page Fournisseur"
-->

<?php $menustatus = 11; 

?>
<html>


    <?php require ('./view/header.php');
    require_once('./config/var_nmclt.php');
    require_once('./config/conx.php');

    $bdd = conx_bdd();

    $result = $bdd->query('SELECT * FROM famille');
    $listFamille = $result->fetchAll();

    $clientReq = $bdd->query('SELECT * FROM clients WHERE numcli = ' . $_GET['id']);
    $clientData = $clientReq->fetch();

    $getLastDate = $bdd->query('SELECT MAX(f.date) FROM facture f left outer join bdsav b on f.idBdsav = b.num left outer join factureindependant i on f.idFactureIndp  WHERE i.clientID ='.$clientData['numcli'].' OR b.numcli = '. $clientData['numcli']);
    $lastFactureDate = $getLastDate->fetch();

    echo '<script>var clientID = '. $_GET['id'].'</script>';


    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {
 
            case 'reglerFacture' :

                if(!empty($_POST['methode']) && !empty($_POST['montant']) && !empty($_POST['montant'])){
                    $rs = reglerFacture($_POST['methode'], $_POST['montant'], $_POST['id'], $_POST['commentaire']);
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
    $getSoldeTotal = $bdd->query('SELECT SUM(f.solde) as solde FROM facture f left outer join bdsav b  on f.idbdsav = b.num  left outer join factureIndependant i on f.idFactureIndp = i.id left outer join commande h on f.idCommande = h.id left outer join clients c  on ( b.numcli = c.numcli or i.clientID = c.numcli or h.clientID = c.numcli) where c.numcli=' . $_GET['id']);
    $res = $getSoldeTotal->fetch();
    $soldeTotal= $res['solde'];

    ?>
<script type="text/javascript">

// Gestion des bouton d'action


$(document).on('click', '.regBtn', function(){
    $('.dynamicReglerModal').load('php/facturation/reglerFacture.php?id='+$(this).attr('value'),function(e){
        $('#reglerModal').modal({show:true});
     });
});

$(document).ready(function(){
    var commandeSet = $.parseJSON($.ajax({
        url:  'php/commande/firstCommandeTypeClient.php',
        type: 'POST',
        data: {id: clientID},
        dataType: "json", 
        async: false
    }).responseText);


// Filtre Custom
$.fn.dataTable.ext.search.push(
    function( settings, data, dataIndex ) {
        var solde = parseFloat( data[10] ) || 0;
 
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

// Generation de la DataTable qui contient les informations  et les boutons

$.fn.dataTable.ext.search.push(
    function( settings, data, dataIndex ) {
        var solde = parseFloat( data[6] ) || 0;
        var status = parseFloat(data[10]);
        if ($('#soldeNot0Box').is(":checked") && solde !=0)
        {
            return true;
        }
        else if ($('#solde0Box').is(":checked") && solde ==0 && status == 4)
        {
            return true;
        }
        else if ($('#toFactureBox').is(":checked") && status == 2)
        {
            return true;
        }
        else if (!$('#solde0Box').is(":checked") && !$('#soldeNot0Box').is(":checked") && !$('#toFactureBox').is(":checked"))
        {
            return true;
        }
        return false;
    }
);

$(document).ready(function() {
    $table =  $('#tableCommande').DataTable( {
        "createdRow": function( row, data, dataIndex){
            if( data['status'] ==  0){
                $( row ).css( "background-color", "#E0E0E0" );
            } else if (data['status'] == 1 ){
                $( row ).css( "background-color", "#ADEBAC" );
            } else if (data['status'] == 2) {
                $( row ).css( "background-color", "#FFBB33" );
            } else if (data['status'] == 3) {
                $( row ).css( "background-color", "#FF3333" );
            }  else if ( data['status'] == 4){
                if( data['solde'] > 0){
                    $( row ).css( "background-color", "#94CEEA" );
                }else{
                    $( row ).css( "background-color", "#6EBF6E" );
                }
            }
        },
        data: commandeSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        order: [[ 0, "desc" ]],
        "columnDefs": [
            { "width": "5%", "targets": 5},
            { "width": "5%", "targets": 6 },
            { "width": "5%", "targets": 7 },
            { "width": "10%", "targets": 8 },
            { "width": "5%", "targets": 9 }
        ],
        columns: [
            { title: "Bon n°",
              data: 'id',
              "render": function(data,type, row){
                return '<a class="btn btn-primary" target="_blank" href="fpdf/Bon de commande.php?q='+row['id']+'">'+data+'</a>';
            }},
            { title: "Client",
              "render": function (data,type, row ) {
                            return row['nom'] + ' ' + row['prenom'];
                        }},
            { title: "N° Tel", data:'tel'  },
            { title: "Adresse Mail", data:'email'  },
            { title: "Commentaire", data:'commentaire'  },
            { title: "Création du bon", data:'dateCreation'  },
            { title: "Tarif", data:'tarif',
              "render": function(data,type, row){
                return '<center>'+data + ' €</center>';
            }},
            { title: "Accompte", data:'accompte',
              "render": function(data,type, row){
                return '<center>'+data + ' €</center>';
            }},
            { title: "Date de commande", data:'dateCommande',
            "render": function(data,type,row){
                var date = '';
                if (data != null){
                    date=data;
                }
                return date;
            }},

            {
                'data': "id",
                "searchable": false,
                 'render': function (data, type, row) {
                    if(row['status'] == 0){
                        if(row['sign'] == 0 ){
                            return '<div style="width:70px;"><button type="button" style="background-color: red;" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['id'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\')" >SIGNER</button><a class="btn dropdown-item" href="completeCommande.php?id='+data+'" >Compléter</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div>';
                        }
                       return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a class="btn dropdown-item" href="completeCommande.php?id='+data+'" >Compléter</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div>';
                   }
                   else if (row['status'] == 1){
                    if(row['sign'] == 0){
                        return '<div style="width:70px;"><button type="button" style="background-color: red;" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['id'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\')" >SIGNER</button><a  type="button" class="btn dropdown-item" href="completeCommande.php?id='+data+'">Modifier</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#confirmCommandeModal" onclick="confirmCommandOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Commander</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button></div>';
                    }
                    return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a  type="button" class="btn dropdown-item" href="completeCommande.php?id='+data+'">Modifier</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#confirmCommandeModal" onclick="confirmCommandOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Commander</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div>';

                   } else if(row['status'] == 2){
                        return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="btn dropdown-item commentaireBtn" value="'+row['id']+'" >Modifier commentaire</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#dateArriveModal" onclick="dateArrive('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Entrer une date d\'arrivée</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#confirmFactureModal" onclick="confirmFactureOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Creer la facture</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#cancelCommandeModal" onclick="cancelModalOpen('+ row['id'] +',  \''+row['nom'] + ' ' + row['prenom']+'\', this)">Annuler la commande</button></div>';
                   } else if(row['status'] == 4){
                        return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a class="btn dropdown-item" href="facturation.php?id='+row['factureID']+'" >Voir Facture</a><button  type="button" class="btn dropdown-item commentaireBtn" value="'+row['id']+'" >Modifier commentaire</button><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#dateArriveModal" onclick="dateArrive('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Entrer une date d\'arrivée</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div>';
                   } else if(row['status'] == 3){
                       return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="btn dropdown-item commentaireBtn" value="'+row['id']+'" >Modifier commentaire</button></div>';
                   }
               }
            },
            {
                title:"Status",
                "visible" : false, 
                data: "status"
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

$(document).ready(function(){

      
var bdsavSet = $.parseJSON($.ajax({
    url:  'php/pec/bdsavGetClient.php',
    type : 'POST',
    data : {id: clientID},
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
     order: [[ 0, "desc" ]],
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
                    timestamp = timestamp + ' jours';
                }
                return '<b>' + row['num'] + '</b><span class="badge badge-danger">'+ timestamp + '</span><div class="imgimp"><a  href="fpdf/newTemplatePec.php?q='+row['num']+'" ><img src="./img/fiche.png" alt="fiche" title="Imprime Fiche PEC" class="img"></a><a  href="fpdf/etiquette.php?q='+row['num']+'" ><img src="./img/etiquette.png" alt="etiquette" title="Imprime étiquette" class="img"></a>';

              } else if (row['etat'] == 'pret'){
                return '<b>' + row['num'] + '</b><span class="badge badge-danger">Prêt</span><div class="imgimp"><a  href="fpdf/newTemplateFacturation.php?q='+row['num']+'" ><img src="./img/restit.png" alt="fiche" title="Imprime Fiche Facturation" class="img"></a><a  href="fpdf/etiquette.php?q='+row['num']+'" ><img src="./img/etiquette.png" alt="etiquette" title="Imprime étiquette" class="img"></a>'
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
                    return ' <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" style="background-color: red;" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['num'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\', 1, '+ row['idFacture'] +')" >SIGNER</button><a type="button" class="btn gotoFactureBtn dropdown-item" href="facturation.php?id='+row['idFacture']+'" >Voir la facture</a><button type="button" class="btn commentaireBtn dropdown-item" value="'+ row['num'] +'" >Modifier : Commentaire</button><div class="col-xs-6 text-left"><a class="btn dropdown-item" role="button" href="newrestitution.php?numsav=' + row['num']+ '">Rendre</a></div><div class="col-xs-6 text-left"><button class="btn clotureBtn dropdown-item" value="'+ row['num'] +'" role="button" >Cloturer</button><button  class="btn dropdown-item" onclick="openValid('+row['num']+',2)" >Mail Facture</button></div></div>';
                  }

                   return ' <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a type="button" class="btn gotoFactureBtn dropdown-item" href="facturation.php?id='+row['idFacture']+'" >Voir la facture</a><button type="button" class="btn commentaireBtn dropdown-item" value="'+ row['num'] +'" >Modifier : Commentaire</button><div class="col-xs-6 text-left"><a class="btn dropdown-item" role="button" href="newrestitution.php?numsav=' + row['num']+ '">Rendre</a></div><div class="col-xs-6 text-left"><button class="btn clotureBtn dropdown-item" value="'+ row['num'] +'" role="button" >Cloturer</button><button  class="btn dropdown-item" onclick="openValid('+row['num']+',2)" >Mail Facture</button></div></div>';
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

// Récupération des information des articles, chargé dans la variable dataSet
$(document).ready(function(){
    var factureSet = $.parseJSON($.ajax({
        url:  'php/facturation/allFactureClient.php',
        type : 'POST',
        data : {id: clientID},
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations des factures et les boutons

$(document).ready(function() {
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
        order: [[ 1, "desc" ]],
        "columnDefs": [
            { "width": "10%", "targets": 0 },
            { "width": "10%", "targets": 1 },
            { "width": "5%", "targets": 3 },
            { "width": "5%", "targets": 4 },
            { "width": "5%", "targets": 5 }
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
            { title: "Commentaire",
              "render": function(data,type, row){
                if( row['idbdsav'] > 0 ){
                    return row['avisvend'];
                } else if (row['idFactureIndp'] > 0 ){
                    return row['commentaire'];
                } else if (row['idCommande']) {
                    return row['commentaire'];
                }
            }},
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
                        } return '<div style="width:130px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:130px;">Menu PEC</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="regBtn btn dropdown-item" value="'+ data +'">Régler</button><a class="btn dropdown-item " href="modificationFacture.php?id='+data+'"  >Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['idbdsav']+',1)" >Mail Facture PEC</button></div>';
                        } else if (row['idFactureIndp'] > 0){
                            return '<div style="width:130px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:130px;">Menu</button><div class="dropdown-menu dropdown-menu-right"><button  type="button" class="regBtn btn dropdown-item" value="'+ data +'">Régler</button><button  type="button" class="duplicateBtn btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateFactureOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><button type="button" class="exportBtn btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#factureToDevisModal" onclick="factureToDevis('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Exporter en Devis</button><a  class="btn dropdown-item" href="modificationFacture.php?id='+data+'" >Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['idFactureIndp']+',2)" >Mail Facture</button></div>';
                        } else if (row['idCommande'] > 0 ){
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

    });

});

$(document).ready(function(){
    var devisSet = $.parseJSON($.ajax({
        url:  'php/devis/alldevisclient.php',
        type : 'POST',
        data : {id: clientID},
        dataType: "json", 
        async: false
    }).responseText);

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
        order: [[ 1, "desc" ]],
        "columnDefs": [
            { "width": "5%", "targets": 5},
            { "width": "5%", "targets": 6 }
        ],
        columns: [
            { title: "Date", data:'date'  },
            { title: "N° Devis",
              data: 'id',
              "render": function(data,type, row){
                return '<a class="btn btn-primary" target="_blank" href="fpdf/Devis_ind.php?q='+row['id']+'">'+data+'</a>';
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
                          return '<div style="width:70px;"><button type="button" style="background-color: red;" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['id'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\')" >SIGNER</button><a class="btn dropdown-item" href="devisToFacture.php?id='+data+'" >Transferer</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateDevisOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><a  type="button" class="btn dropdown-item" href="modifDevis.php?id='+data+'">Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button></div></div>';
                        }

                         return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a class="btn dropdown-item" href="devisToFacture.php?id='+data+'" >Transferer</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateDevisOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><a  type="button" class="btn dropdown-item" href="modifDevis.php?id='+data+'">Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button></div></div>';
                   }
                   else if (row['factureID'] > 0){

                        if(row['sign'] ==0 ){
                          return '<div style="width:70px;"><button type="button" style="background-color: red;" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><button style="background-color: red;" type="button" class="btn signBtn dropdown-item text-white" onclick="openSignature('+ row['id'] +', \''+ row['nom'] +'\', \''+ row['prenom'] +'\')" >SIGNER</button><a target="_blank" class="btn dropdown-item" href="fpdf/Facture_ind.php?q='+data+'" >Voir Facture</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateDevisOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><a  type="button" class="btn dropdown-item" href="modifDevis.php?id='+data+'">Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button></div></div>'
                        }
                    return '<div style="width:70px;"><button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a target="_blank" class="btn dropdown-item" href="fpdf/Facture_ind.php?q='+data+'" >Voir Facture</a><button type="button" class="btn dropdown-item" data-toggle="modal" data-target="#accompteModal" onclick="addAccompteOpen('+ row['id'] +', '+row['tarif'] +','+row['accompte']+', \''+row['nom'] + ' ' + row['prenom']+'\', this)">Ajouter Accompte</button><button  type="button" class="btn dropdown-item" value="'+ data +'" data-toggle="modal" data-target="#duplicateModal" onclick="duplicateDevisOpen('+ data +',\''+row['nom'] + ' ' + row['prenom']+'\')" >Dupliquer</button><a  type="button" class="btn dropdown-item" href="modifDevis.php?id='+data+'">Modifier</a><button  class="btn dropdown-item" onclick="openValid('+row['id']+')" >Mail</button></div></div>';
                   }
               }
            }
        ]});
    });
});



// Filtre custom

$.fn.dataTable.ext.search.push(
    function( settings, data, dataIndex ) {
        var solde = parseFloat( data['solde'] ) || 0;
 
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
    }

}

function dateArrive(commandID, nom){
    $('#nomClient2').text(nom);
    $('#commandeActionID2').val(commandID);

}

function confirmFactureOpen(commandeID, nom){
    $('#commandeActionID4').val(commandeID);
    $('#nomClient4').text(nom);
}

function cancelModalOpen(commandeID, nom){
    $('#commandeActionID3').val(commandeID);
    $('#nomClient3').text(nom);
}
function addAccompteOpen(commandeID, montant, accompte, header, getRow) {
    $('#commandeIDV').val(commandeID);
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

function confirmCommandOpen(commandeID, nom){
    $('#commandeActionID').val(commandeID);
    $('#nomClient').text(nom);
}

$(document).on('click', '.commentaireBtn', function(){
    $('.dynamicCommentaire').load('php/commande/modifComm.php?id='+$(this).attr('value'),function(e){
        $('#commentaireModal').modal({show:true});
     });
});

</script>

    <body>

        <?php 
            include("menu.php");     
        ?>
        <div class=" container-fluid col-lg-8 col-md-11 mt-5" style="padding-top: 50px" id="page_fournisseur">
            <div class="row ">
                <h3 class="mx-auto"> 
                    <a class="btn " role="button" href="client.php" style="background-color: #A0A0A0; width: 120px; color: white; font-weight: bold; font-size: 20px; margin-right: 35px" ><div class="row align-items-center "> <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img"> <span  style="color: white; padding-left: 10px;">Retour</span> </div> 
                    </a> <?php echo $clientData['nom'].' '.$clientData['prenom']; ?>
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
                <b>Téléphone : </b> <?php echo $clientData['tel']; ?><br/>
                <b>Email : </b> <?php echo $clientData['email']; ?><br/>
                <?php if (!empty($clientData['email_cc'])): ?>
        <b>Email CC : </b> <?php echo $clientData['email_cc']; ?><br/>
        <?php endif; ?>
                <hr />
                <h5 style="text-decoration: underline;"> Adresse :</h5>
                <b>Adresse : </b> <?php echo $clientData['adresse']; ?><br/>
                <b>Code postal : </b> <?php echo $clientData['cp']; ?><br/>
                <b>Ville : </b> <?php echo $clientData['ville']; ?>
            </div>

            <div class="col-1"></div>

            <div class="col-2">
                <h4>Informations facture :</h4>
                <hr />
                <b>Solde dû total : </b> <?php echo round($soldeTotal,2); ?> €<br/>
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
                <table id="tableFactures" class="display table " style=" border: 2px solid black;border-radius: 5px;" />
            </div>
        </div>

        <div class="row justify-content-center" id="factureList">
            <div class="col-10 py-3">
                <table id="tableDevis" class="display table " style=" border: 2px solid black;border-radius: 5px;" />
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

        <div class="col-10">
                <h3>Liste des Devis</h3>
        <div>
        <div class="page-section container-fluid col-lg-11 mx-auto" id="devisList">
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
        <div class="page-section container-fluid col-lg-11 mx-auto my-5">

<div class="col-10">
    <h3>Liste des machine pris en charges non restitués</h3>
<div>
<table id="tablePEC" class="datatable table" width="100%" style=" border: 2px solid black;border-radius: 5px;" />
<div class="row justify-content-center" id="factureList">
    <table id="tablePEC" class="datatable table" width="100%" style=" border: 2px solid black;border-radius: 5px;" />
</div>
<?php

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
<div class="page-section container-fluid col-lg-8 col-md-12 mx-auto mt-5 pb-0 mb-0" id="index_commande">
    <div class="row justify-content-center" >
        <h1>Bon de commande</h1>
        <a class="btn " role="button" href="CreateCommande.php" style="background-color: #A0A0A0; width: 340px; color: white; font-weight: bold; font-size: 20px;height: 54px;margin-left: 20px" >
            <div class="row align-items-center ">
                <span  style="color: white; padding-left: 10px; margin-left: 10px">Nouveau Bon de commande</span>
                <img src="./img/arrow-right.png"  alt="Nouveau Devis" title="Nouveau Devis" class="img">
            </div> 
        </a>
    </div>
    <?php     
        if (isset($msg)) echo $msg; 
    ?>
</div>
        </div>
        <div class="row justify-content-center mt-5">

            </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="commandeList">
            <h3>Liste des commandes</h3>
            <table id="tableCommande" class="display table " width="100%" style=" border: 2px solid black;border-radius: 5px;"/>

         </div>

     <!-- Modal accompte pour la commande -->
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
                        <input hidden name="commandeID" id="commandeID" value="" />
                        <div class="col-sm-12">
                            <h6>Ajoutez un nouveau réglement d'accompte pour cette commande :</h6>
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
    <!-- Fin modal accompte pour la commande -->


    <!-- Modal de confirmation de commande réalisé -->

     <div class="modal fade" id="confirmCommandeModal" tabindex="-1" role="dialog" aria-labelledby="confirmCommandeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document">
            <div class="modal-content">
                <form method="post" action="proceedCommande.php" >
                  <div class="modal-header">  
                    <h5 class="modal-title">Valider la réalisation de la commande</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                  </div>  
                  <div class="modal-body">
                    <p>Cliquez sur valider pour confirmer la réalisation de la commande de <bold style="font-weight: bold;" id="nomClient"></bold>.</p>
                    <p><span>*</span>Selectionnez la date dans la page de modification de la commande pour une date différente de la date actuelle.</p>
                    <input hidden name="action" value="validCmd" />
                    <input hidden name="commandeID" id="commandeActionID" value="" />
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                    <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="validCmdBtn" type="submit">Valider</button>
                </div> 
                </form>        
            </div>
        </div>
    </div>
 </div>

<!-- Fin de confirmation de commande réalisé-->


    <!-- Modal de confirmation de commande annulée -->

     <div class="modal fade" id="cancelCommandeModal" tabindex="-1" role="dialog" aria-labelledby="cancelCommandeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document">
            <div class="modal-content">
                <form method="post" action="canceledCommande.php" >
                  <div class="modal-header">  
                    <h5 class="modal-title">Valider l'annulation de la commande</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                  </div>  
                  <div class="modal-body">
                    <p>Valider pour confirmer <span>l'annulation de la commande</span> de <bold style="font-weight: bold;" id="nomClient2"></bold>.</p>
                    <input hidden name="action" value="cancelCmd" />
                    <input hidden name="commandeID" id="commandeActionID2" value="" />
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                    <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="validCmdBtn2" type="submit">Valider</button>
                </div> 
                </form>        
            </div>
        </div>
    </div>
 </div>

<!-- Fin de confirmation de commande annulée-->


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
    
    
<!-- Fin d'envoie de mail de mail-->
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
        sendMail(mailID,'PHPMailer/sendBonEffectue.php', $('#mailComment').val());
    } 
</script>