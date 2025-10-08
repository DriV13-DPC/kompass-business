<!DOCTYPE html>
<!--
Script "Creation de facture d'achat"
-->

<?php $menustatus = 10; ?>
<html>
<?php 
    require ('./view/header.php'); //génère header
    if(isset($_GET['m']))   {
        $codemach = $_GET['m'];

    }
    if (isset( $_POST['tel'])){
        $currentPageTel = $_POST['tel'];
    }

    $currentPageIdSociete = -1;

    ?>

<script type="text/javascript">
    var listArticle = {};
    var prixTotal = {};
    var minifiedListArticle = {};
    var tempKey = 0;
    var temp = 0;
    var tempID = 0;

//Fonction du modal d'ajout d'ARTICLE ------------------------------------------------------------------------------------------

    // ajout de la modification automatique de la TVA en fonction du choix de la famille d'article
    $(document).on('change', '.familleClass', (event) => {

            $('.TVAClass').val( event.target.options[event.target.selectedIndex].dataset.attrtva *100);
            $('.TVAvalue').text(event.target.options[event.target.selectedIndex].dataset.attrtva *100);

            if($('.prixAchatClass').val() != '' && $('.prixHTClass').val() !='' ){

                var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                $('.prixTTCClass').val(parseFloat(T + Number.EPSILON).toFixed(2));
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
// FIN Fonction du modal d'ajout d'article ------------------------------------------------------------------------------------------


    // Fonctions de liste d'articles ----------------------------------------------------------------------------------------------------

    function updateTotal(){
        var keyList = Object.keys(minifiedListArticle);
        var total = 0;
        for (var key of keyList ) {
            total += minifiedListArticle[key].quantite * minifiedListArticle[key].Achat;
        }
        total = parseFloat(total).toFixed(2);
        $('#totalLabel').text('Total Achat: ' + total+ '€');
        $('#tarif').val(total);
        $("#jsonListArticle").val(JSON.stringify(minifiedListArticle));

    }

    function saveTempBtnID(el, id){
            tempID = id;
            temp = el;
    }

    function validSuppr(){
        while (temp.parentNode && temp.tagName.toLowerCase() != 'tr') {
            temp = temp.parentNode;
          }

          // If el has a parentNode it must be a TR, so delete it
          if (temp.parentNode) {
            temp.parentNode.removeChild(temp);
            delete listArticle[tempID];
            delete minifiedListArticle[tempID];
            updateTotal();
          }

    }

    function updateRow(id){
        var pAchat = $('#prixAchat'+id).val();
        var quantite = $('#quantite'+id).val();
        var pHT = $('#HT'+id).val();

        minifiedListArticle[id].quantite = parseInt(quantite);
        minifiedListArticle[id].Achat = parseFloat(pAchat).toFixed(2);
        minifiedListArticle[id].HT = parseFloat(pHT).toFixed(2);

        var totalAchat = pAchat*quantite;
        $('#achatTot'+id).text(parseFloat(totalAchat).toFixed(2) + ' €');

        TTCu = parseFloat(pHT * (1+ listArticle[id].tva/100) ).toFixed(2);

        $('#TTC'+id).text(TTCu + ' €');

        console.log(minifiedListArticle);
        updateTotal();

    }

    // Desactive la touche entrée pour éviter les submits
    $(document).ready(function() {
      $(window).keydown(function(event){
        if(event.keyCode == 13) {
          event.preventDefault();
          return false;
        }
      });
    });


    function commentEvent(el,id){
        saveTempBtnID(el, id);
        $('#commentaireValue').val(minifiedListArticle[tempID].commentaire);
    }

    function validCommentaire() {
        var commentaire = $('#commentaireValue').val();
        if(commentaire.length > 0){
            minifiedListArticle[tempID].commentaire = commentaire;
            listArticle[tempID].commentaire = commentaire;
            $('#designation'+tempID).html(listArticle[tempID].designation + '<span class="commSpan"> '+commentaire+'</span>');
        } else if (commentaire.length ==0 ){
            $('#designation'+tempID).html(listArticle[tempID].designation);
        }
        $('#commentaireValue').val('');
        updateTotal();
    }
    // FIN : Fonctions de liste d'articles ----------------------------------------------------------------------------------------------------
    
    function showInfo(str, link, txt, id) {

        if (str == "") {
            document.getElementById(txt).innerHTML = "";
            return;
        }
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else { // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById(txt).innerHTML = this.responseText;
            }
        }
        xmlhttp.open("GET", link + "?q=" + str + "&id=" + id, true);
        xmlhttp.send();

    }

    // Initialisation de la liste d'article
    $(document).ready(function() {

        if( $('#societeID').val() > 0 ){
            showInfo('autoLoad', 'verifySociete.php', 'txtSociete',  $('#societeID').val());
        }


        // Initialisation des formulaires:

        $("#ajoutArticleForm").validate({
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
                type : "Selectionnez le type d'article",
                famille : "Selectionnez une famille d'article",
                prixAchat : "*",
                prixHT : "*",
                margePourcent : "*",
                margeNum : "*",
                prixTTC : "*",
                quantite : "*",
                margePourcent : "*",
            },
            submitHandler : function (form) {
                
                 var idFromAddArticle = -1;
                    $.ajax({
                       url : 'php/tableArticle/addArticle.php',
                       type : 'POST',
                       data : $(form).serialize(),
                       dataType : 'json', 
                       success : function(code_html, statut){
                        console.log(code_html);
                        idFromAddArticle = code_html;
                        
                        listArticle[tempKey] = {'id':idFromAddArticle, 'prixTTC':$('#prixTTC').val(), 'quantite':0, 'Qinit': $('#quantite').val(), 'type':$('#type').val(), 'remise':"0", 'prixHT':$('#prixHT').val(), 'tva':$('#TVA').val(), 'designation':$('#designation').val(), 'commentaire':'', 'prixAchat': $('#prixAchat').val(), 'prixArbitraire':'-1'};
                        minifiedListArticle[tempKey] = {'id':idFromAddArticle, 'quantite':1, 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1', 'Achat': $('#prixAchat').val(), 'HT' : $('#prixHT').val()};

                        var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
                        var newRow   = tableRef.insertRow(tableRef.rows.length);
                        var newCell  = newRow.insertCell(0);
                        var div = document.createElement("div");
                        div.innerHTML ='<div id="designation'+ tempKey +'">'+ $('#designation').val()+'</div>';
                        div.style.width = '200px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(1);
                        var div = document.createElement("div");
                        div.innerHTML ='<input class="form-control" onchange="updateRow('+ tempKey +')" id="prixAchat'+ tempKey +'" value="'+ $('#prixAchat').val() +'"></input>';
                        div.style.width = '100px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(2);
                        var div = document.createElement("div");
                        div.style.width = '100px';
                        div.innerHTML = '<input class="form-control"  onchange="updateRow('+ tempKey +')" id="quantite'+ tempKey +'" value="1"></input>';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(3);
                        var div = document.createElement("div");
                        div.innerHTML ='<div class="form-control" style="background-color:#E1E1E1;" id="achatTot'+ tempKey +'">'+$('#prixAchat').val()+'€</div>';
                        div.style.width = '100px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(4);
                        var div = document.createElement("div");
                        div.innerHTML ='<input class=" form-control" onchange="updateRow('+ tempKey +')" id="HT'+ tempKey +'"  value="'+$('#prixHT').val()+'"></input>';
                        div.style.width = '100px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(5);
                        var div = document.createElement("div");
                        div.innerHTML ='<div class="form-control" style="background-color:#E1E1E1;" id="TTC'+ tempKey +'">'+$('#prixTTC').val()+'€</div>';
                        div.style.width = '100px';
                        newCell.appendChild(div);

                    var newCell  = newRow.insertCell(6);
                    var div = document.createElement("div");
                    div.innerHTML = '<div class="row justify-content-center"><button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#commentaireModal" onclick="commentEvent(this,'+ tempKey +')">...</button><button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ tempKey +')">x</button></div>';
                    newCell.appendChild(div);

                        $(this).val('');
                        updateTotal();
                        tempKey++;
                       },

                       error : function(resultat, statut, erreur){
                         console.log('error');
                       },
                       complete : function(resultat, statut){
                            $('#modalAjoutArticle').modal('toggle');
                            $('#designation').val('');
                            $('#type').val('');
                            $('#famille').val('');
                            $('#prixAchat').val('');
                            $('#prixHT').val('');
                            $('#margePourcent').val('');
                            $('#margeNum').val('');
                            $('#TVA').val('');
                            $('#prixTTC').val('');
                            $('#quantite').val('');
                       }
                    });
            }
        });

        $('#ajoutFamilleForm').validate({
            rules :{
                designationFamille : 'required',
                TVAFamille : 'required'
            },
            messages: {
                designationFamille : 'Choississez un nom',
                TVAFamille : 'Selectionnez le montant de TVA'
            },
            submitHandler : function (form) {
                var idFamilleFix = 0;
                $.ajax({
                   url : 'php/tableFamille/addFamille.php',
                   type : 'POST',
                   data : $(form).serialize(),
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
                        $('#famille').append('<option data-attrtva="'+val+'" value="'+idFamilleFix+'">'+$('#designationFamille').val()+'</option>'); 
                        $('#modalAjoutFamille').modal('toggle');
                        $('#designationFamille').val('');
                        $('#TVAFamille').val('0');
                   }
                });
            }
        });

        $("#addFournisseurForm").validate({
            rules :{
                societe : "required",
                tel : "required",
                adresse : "required",
                cp : "required",
                ville : "required",
            },
            messages: {
                societe : "*",
                tel : "*",
                adresse : "*",
                cp : "*",
                ville : "*",
            },
            submitHandler : function (form) {
                    $.ajax({
                       url : 'php/fournisseur/addFournisseur.php',
                       type : 'POST',
                       data : $(form).serialize(),
                       dataType : 'json',
                       success : function(code_html, statut){
                        console.log(code_html);
                        showInfo(code_html, 'verifySociete.php', 'txtSociete', code_html);
                        $('#societeID').val(code_html);
                        $('#modifSocieteBtn').val(code_html);
                       },

                       error : function(resultat, statut, erreur){
                         console.log('error');
                       },
                       complete : function(resultat, statut){
                           $('#nomSociete').val($('#societe').val());
                            $('#modalAjoutFournisseur').modal('toggle');
                            $('#societe').val('');
                            $('#tel').val('');
                            $('#adresse').val('');
                            $('#cp').val('');
                            $('#ville').val('');
                            $('#email').val('');
                       }
                    });
            }
        });
    });
    // FIN initialisation des formulaires

    $(function () {
        $(".cli").autocomplete({
            source: "searchFournisseur.php",
            minLength: 1,
            select: function (event, ui) {
                document.getElementById('societeID').value = ui.item.id;
                $('#modifSocieteBtn').val(ui.item.id);
                showInfo(ui.item.value, 'verifySociete.php', 'txtSociete', ui.item.id);

            }
        });
    });

    $(function(){
    $(".articleClass").autocomplete({
                source: "findArticle_priseEnCharge.php",
                minLength: 1,
                select: function (event, ui) {
                    listArticle[tempKey] = {'id':ui.item.id, 'prixTTC':ui.item.prixTTC, 'quantite':0, 'Qinit': ui.item.quantite, 'type':ui.item.type, 'remise':"0", 'prixHT':ui.item.prixHT, 'tva':ui.item.tva, 'designation':ui.item.designation, 'commentaire':'', 'prixAchat': ui.item.prixAchat, 'prixArbitraire':'-1'};
                    minifiedListArticle[tempKey] = {'id':ui.item.id, 'quantite':1, 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1', 'Achat': ui.item.prixAchat, 'HT' : ui.item.prixHT};

                    var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
                    var newRow   = tableRef.insertRow(tableRef.rows.length);
                    var newCell  = newRow.insertCell(0);
                    var div = document.createElement("div");
                    div.innerHTML ='<div id="designation'+ tempKey +'">'+ ui.item.designation+'</div>';
                    div.style.width = '200px';
                    newCell.appendChild(div);

                    var newCell  = newRow.insertCell(1);
                    var div = document.createElement("div");
                    div.innerHTML ='<input class="form-control"  onchange="updateRow('+ tempKey +')"  id="prixAchat'+ tempKey +'" value="'+ ui.item.prixAchat +'"></input>';
                    div.style.width = '100px';
                    newCell.appendChild(div);

                    var newCell  = newRow.insertCell(2);
                    var div = document.createElement("div");
                    div.style.width = '100px';
                    div.innerHTML = '<input class="form-control"  onchange="updateRow('+ tempKey +')"  id="quantite'+ tempKey +'" value="1"></input>';
                    newCell.appendChild(div);

                    var newCell  = newRow.insertCell(3);
                    var div = document.createElement("div");
                    div.innerHTML ='<div class="form-control"  style="background-color:#E1E1E1;" id="achatTot'+ tempKey +'">'+ui.item.prixAchat+'€</div>';
                    div.style.width = '100px';
                    newCell.appendChild(div);

                    var newCell  = newRow.insertCell(4);
                    var div = document.createElement("div");
                    div.innerHTML ='<input class=" form-control"  onchange="updateRow('+ tempKey +')" id="HT'+ tempKey +'"  value="'+ui.item.prixHT+'"></input>';
                    div.style.width = '100px';
                    newCell.appendChild(div);

                    var newCell  = newRow.insertCell(5);
                    var div = document.createElement("div");
                    div.innerHTML ='<div class="form-control" style="background-color:#E1E1E1;" id="TTC'+ tempKey +'">'+parseFloat(ui.item.prixTTC).toFixed(2).toString()+'€</div>';
                    div.style.width = '100px';
                    newCell.appendChild(div);

                    var newCell  = newRow.insertCell(6);
                    var div = document.createElement("div");
                    div.innerHTML = '<div class="row justify-content-center"><button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#commentaireModal" onclick="commentEvent(this,'+ tempKey +')">...</button><button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ tempKey +')">x</button></div>';
                    newCell.appendChild(div);

                    $(this).val('');
                    updateTotal();
                    tempKey++;
                    return false;
    
                }
            });
});



// Fonction de gestion de la modification des info du fournisseur

$(document).on('click', '#modifSocieteBtn', function(){
    if($(this).attr('value') > 0){
        $('.dynamicmodalModifSociete').load('php/fournisseur/modifFournisseur.php?id='+$(this).attr('value'),function(e){
            $('#modalModifSociete').modal('toggle');

        // Initialisation des submits
        $("#modifFournisseurForm").validate({
            rules :{
                societe : "required",
                tel : "required",
                adresse : "required",
                cp : "required",
                ville : "required"
            },
            messages: {
                societe : "Choissisez un nom",
                tel : "Entrez un num. de tel.",
                adresse : "*",
                cp : "*",
                ville : "*"
            },
            submitHandler : function (form) {
                    $.ajax({
                       url : 'php/fournisseur/modifFournisseurFnc.php',
                       type : 'POST',
                       data : $(form).serialize(),
                       dataType : 'json',
                       success : function(code_html, statut){
                        console.log(code_html);
                       },

                       error : function(resultat, statut, erreur){
                         console.log('error');
                       },
                       complete : function(resultat, statut){

                            $('#modalModifSociete').modal('toggle');
                            $('#societeModif').val('');
                            $('#telModif').val('');
                            $('#adModif').val('');
                            $('#cpModif').val('');
                            $('#viModif').val('');
                            $('#mailModif').val('');
                            $('#idModif').val('');
                       }
                    });
            }
        });

         });
    }
});

</script>

<body>
    <?php include("menu.php"); ?>
    <div class="page-section container-fluid col-lg-8 mx-auto my-5" id="page_factureAchat">
        <?php if(isset($msg)) echo $msg;?>
        <div class="row justify-content-center" >
            <a class="btn " role="button" href="factureAchat.php" style="background-color: #A0A0A0; width: 120px; color: white; font-weight: bold; font-size: 20px; margin-right: 35px" >
                <div class="row align-items-center ">
                 <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img">
                 <span  style="color: white; padding-left: 10px;">Retour</span>
                  </div> 
            </a>
            <h1 class="">Créer une facture d'achat</h1>
        </div>
        <form method="post" action="newFactureAchat.php" autocomplete="off">
            <div class="row">
                <fieldset class="col-sm border border-dark rounded">
                    <h4>Information de la facture d'achat</h4>
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="col-sm ">
                                <div class="form-row">
                                    <div class="from-group col-md-7">
                                        <label for="nomSociete">Societe<span>*</span></label>
                                        <input autocomplete="new-password"  type="text" name="nomSociete" id="nomSociete"
                                            class="form-control cli" placeholder=""
                                            value="<?php echo isset( $currentPageTel) ?  $currentPageTel : '' ?>" required
                                            autofocus />
                                    </div>


                                    <!--BOUTON MODAL NOUVEAU FOURNISSEUR --------------------------------------------------->

                                    <div class="form-group col-md-5">
                                        <label for="newcli">&nbsp;</label>
                                        <button type="button" class="btn btn-outline-danger btn-rounded btn-block"
                                            data-toggle="modal" data-target="#modalAjoutFournisseur">Nouveau Fournisseur</button>
                                    </div>
                                </div>

                                <!----------------------------------------------------------------------------------->

                                <!-- Modifier Info fournisseur btn -->
                                <div class="row" >
                                    <div class="col-md-7" > </div>
                                    <button id="modifSocieteBtn" type="button" value="<?php echo $currentPageIdSociete;?>"  class=" btn btn-outline-danger btn-rounded ">Modifier info société</button>
                                </div>
                                <!-- Fin modif fournisseur btn -->

                                <div class="form-row">
                                    <div class="form-group">
                                        <input hidden id="societeID" name="societeID" value="<?php echo $currentPageIdSociete;?>" />
                                        <input hidden value="newFacture" name="action" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm ">
                                <div class="mx-auto col-md-10 my-10">
                                    <label for="telcli">Récapitulatif société</label>

                                    <div class="row">
                                        <div class="group col-md-12" id="txtSociete">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="commentaire">Ajouter un commentaire</label>
                        <textarea name="commentaire" id="commentaire" rows="5" cols="45" style="resize:none;"
                            class="form-control"></textarea>
                        <span class="pull-right label label-default" id="count_message"></span>
                    </div>

                        <!-- New:22/06/2020 ajout des articles à la page de prise en charge -->
                        <div class="form-row">
                            <div class="form-group col-md-5">
                                    <label >Article</label>
                                <input type="text" name="article" id="article" class="form-control articleClass" placeholder="Rechercher" autofocus />
                                <input hidden  value="" name="jsonListArticle" id="jsonListArticle" />
                            </div>


                            <div class="form-group col-md-3">
                                <label for="newArticle">&nbsp;</label>
                                <button type="button" class="btn btn-outline-danger btn-rounded btn-block"
                                    data-toggle="modal" data-target="#modalAjoutArticle">Nouvel Article</button>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <div class="d-flex justify-content-between">
                                    <label >Récapitulatif</label>
                                    <label id="totalLabel">Total: 0€</label>
                                </div>
                                <table id="articleTable" class="table ">
                                  <thead class="thead-dark">
                                    <th>Article</th>
                                    <th>Prix achat unitaire</th>
                                    <th>Quantité</th>
                                    <th><strong style="color: yellow">Montant Achat Total</strong></th>
                                    <th>HT unitaire (vente)</th>
                                    <th>TTC unitaire (vente)</th>
                                    <th>Option</th>
                                  </thead>
                                  <tbody class="table-striped">
                                      
                                  </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Fin Article 22/06/20 -->

                    </div>
                </fieldset>
            </div>
            <div class="col-lg-3 mx-auto">
                <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 "
                    type="submit">Valider</button>
            </div>
        </form>
    </div>

    <!--
--  ZONE MODAL 
--
-->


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
                         <form method="post"id="addFournisseurForm" >
                            <fieldset>
                                <input type='hidden' name='action' value='addFournisseur' />
                                <div class="form-row">
                                    <div class="col-8">
                                        <label for="societe">Societe</label>
                                        <input type="text" name="societe" id="societe" class="form-control" required/>
                                    </div>
                                    <div class="col-4">
                                        <label for="tel">Téléphone</label>
                                        <input class="form-control" type="text" name="tel" id="tel" placeholder="069----" required/>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <label for="adresse">Adresse</label>
                                    <input class="form-control" type="text" name="adresse" id="adresse" required/>
                                </div>
                                <div class="form-row">
                                    <div class="col-4">
                                        <label for="cp">Code postal</label>
                                        <input class="form-control" type="text" name="cp" id="cp" placeholder="974--" required/>
                                    </div>
                                    <div class="col-4">
                                        <label for="ville">Ville</label>
                                        <input class="form-control" type="text" name="ville" id="ville" required />
                                    </div>
                                </div>
                                <div class="form-row " style="margin-bottom: 20px">
                                    <label for="adresse">Email</label>
                                    <input class="form-control " type="text" name="email" id="email" placeholder="aaa@bbb.com" required/>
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

    <!-- Modal suppression d'article -->
    <div class="modal fade" id="supprModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
             <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="supprModalTitle">Etes-vous sûr de vouloir supprimer l'article?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Non</button>
                    <button class="btn btn-primary" data-dismiss="modal" onclick="validSuppr()" >Oui</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin modal suppression d'article -->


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
                     <form id="ajoutArticleForm" method="post" >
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
                                        <select class="form-control familleClass" name="famille" tabindex="11" id="famille" required>
                                            <option value="" selected disabled hidden>Choisir une famille</option>
                                            <?php 
                                                $listF = $bdd->query('SELECT * FROM famille');
                                                $listFamille = $listF->fetchAll();
                                                foreach ($listFamille as $row => $famille) {
                                                    echo '<option data-attrtva="'. $famille['tva'] .'" value="'.$famille['id'] . '">'. $famille['designation'] . '</option>';
                                                }
                                            ?>
                                        </select>

                                    </div>
                                    <div class="col-md-1"> </div>
                                    <div class="col-md-4" > 
                                        <label for="type">Type</label>
                                       <select class="form-control typeClass" name="type" tabindex="12" id="type" required>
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
                                    <div class="col-md-10" >
                                         <label for="adresse">Quantité Initial </label> (Indique la quantité déjà en stock avant l'achat)
                                        <div class="col-md-6 px-0"><input type="text" name="quantite" id="quantite" class="form-control quantiteClass" tabindex="19" required /></div>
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
                         <form id="ajoutFamilleForm" method="post" >
                            <input type='hidden'  name='action' value='addFamille' />
                                <fieldset >
                                    <div class="form-row ">
                                        <div class="form-group col-md-8">
                                            <label for="nom">Désignation</label>
                                            <input type="text" name="designationFamille" id="designationFamille" class="form-control " tabindex="30" required autofocus />
                                        </div>
                                        <div class="col-md-4" > 
                                            <label for="nom">TVA (%)</label>
                                            <input type="text" name="TVAFamille" id="TVAFamille" class="form-control " value="0" tabindex="31" required autofocus />
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-md-auto mx-auto">
                                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " tabindex="32" id="ajouterFamilleBtn" type="submit">Valider</button>
                                        </div>
                                    </div>
                                </fieldset>
                        </form>
                    </div>
              </div>
            </div>
        </div>
        <!-- Fin ajout de famille -->

    <!-- Modal de modification de fournisseur -->

    <div class="modal " id="modalModifSociete" tabindex="-1" role="dialog" aria-labelledby="modalModifSocieteLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
                <div class="modal-content dynamicmodalModifSociete">

                </div>
            </div>
        </div>

    <!-- Fin de modal de modification de fournisseur -->

     <!-- Modal commentaire sur article -->
    <div class="modal fade" id="commentaireModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
             <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commentaireModalTitle">Ajouter un commentaire</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-sm-12">
                        <h6>Créer un commentaire s'affichera après le nom de l'article :</h6>
                        <textarea id="commentaireValue" rows="5" cols="45" class="form-control" maxlength="100" value="0" style="background-color: #fafeff; resize:none;"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary" data-dismiss="modal" onclick="validCommentaire()" >Valider</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin modal commentaire sur article -->
</body>

</html>