<!DOCTYPE html>
<!--
Script "Fiche de prise en charge"
-->

<?php $menustatus = 10; ?>
<html>
<?php 
    require ('./view/header.php'); //génére header
    ?>


<script src="js/tableAutomatique.js"></script>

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
        var keyList = Object.keys(listArticle);
        var total = 0;
        var incompleteFlag = 0;
        var sommeAchat = 0;
        for (var key of keyList ) {
            if (listArticle[key].complet == 0) {
                incompleteFlag = 1;
            }
            sommeAchat += parseFloat(listArticle[key].prixAchat)*listArticle[key].quantite;
            if(parseFloat(listArticle[key].remise)>0){
                if(listArticle[key].remise.includes('%')){
                    if(listArticle[key].prixArbitraire > 0 ){ // Cas % et Arbitraire
                        
                        total += parseFloat(parseFloat(listArticle[key].prixArbitraire)*(1+parseFloat(listArticle[key].tva/100))).toFixed(2)*listArticle[key].quantite*(1-(parseFloat(listArticle[key].remise)/100));
                    }else{ // Cas % Uniquement
                        total += parseFloat(listArticle[key].prixTTC)*listArticle[key].quantite*(1-(parseFloat(listArticle[key].remise)/100)); 
                    }             
                }
                else{
                    if(listArticle[key].prixArbitraire > 0 ){ // Cas € et Arbitraire
                        total += parseFloat(parseFloat(listArticle[key].prixArbitraire) - parseFloat(listArticle[key].remise)).toFixed(2)*(1+parseFloat(listArticle[key].tva/100))*listArticle[key].quantite;
                    } else { // Cas € Uniquement
                        total += (parseFloat(listArticle[key].prixHT) - parseFloat(listArticle[key].remise))*(1+parseFloat(listArticle[key].tva/100))*listArticle[key].quantite;
                    }
                } 
            }
            else{
                if(listArticle[key].prixArbitraire > 0 ){ // Arbitraire
                    total += parseFloat(parseFloat(listArticle[key].prixArbitraire)*(1+parseFloat(listArticle[key].tva/100))).toFixed(2)*listArticle[key].quantite;
                } else { // Cas sans remise ni prix arbitraire
                    total += parseFloat(listArticle[key].prixTTC)*listArticle[key].quantite;
                }
            }
        }
        total = parseFloat(total).toFixed(2);
        $('#totalLabel').text('Total: ' + total+ '€');
        $('#margeNumLabel').text('Marge : '+ parseFloat(total - sommeAchat).toFixed(2)+'€');
        $('#tarif').val(total);
        $("#jsonListArticle").val(JSON.stringify(minifiedListArticle));
        if(incompleteFlag == 0) {
            $('#completeButton').prop("disabled", false);
        } else {
            $('#completeButton').prop("disabled", true);
        }
        $('#accompteIndicatif').text(parseFloat(0.33*total).toFixed(2));

    }

    function commentEvent(el,id){
        saveTempBtnID(el, id);
        $('#commentaireValue').val(minifiedListArticle[tempID].commentaire);
    }


    function prixArbitraire(el,id){
        if (parseFloat(minifiedListArticle[id].prixArbitraire)>0) {
            $('#prixArbitraireValue').val(minifiedListArticle[id].prixArbitraire);
        }else{
            $('#prixArbitraireValue').val(0);
        }
        saveTempBtnID(el, id);
        $('.currentValueHT').text(listArticle[tempID].prixHT);
        $('.currentValueAchat').text(listArticle[tempID].prixAchat);
    }

    function RemiseLoadModal(el,id){
        saveTempBtnID(el,id);
        if (parseFloat(minifiedListArticle[id].remise)>0) {
            $('#remiseValue').val(minifiedListArticle[id].remise);
        }else{
            $('#remiseValue').val(0);
        }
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

// Gestion du bouton entré pour valider les différents dialogs.

    $(document).on('keypress','#commentaireValue',function(e){
        if(e.which == 13){
            validCommentaire();
            $('#commentaireModal').modal('toggle');
        }
    });

    $(document).on('keypress','#prixArbitraireValue',function(e){
        if(e.which == 13){
            validPrixArbitraire();
            $('#prixArbitraireModal').modal('toggle');
        }
    });

    $(document).on('keypress','#remiseValue',function(e){
        if(e.which == 13){
            validRemise(false);
            $('#remiseModal').modal('toggle');
        }
    });

    function validRemise(flag, temp){
        if(flag){
            var remise = listArticle[tempID].remise;
        }else{
            var remise = $('#remiseValue').val();
        }
        var prixArbitraire = listArticle[tempID].prixArbitraire;

        if(parseFloat(remise)>0 || flag){
            minifiedListArticle[tempID].remise = remise;
            listArticle[tempID].remise = remise;

            if(remise.includes('%')){
                if( prixArbitraire > 0){ // % et prix arbitraire

                    var ttc = parseFloat(prixArbitraire*(1+parseFloat(listArticle[tempID].tva/100))).toFixed(2);
                    var prixRemise = ttc*(1-(parseFloat(remise)/100));
                    prixRemise = parseFloat(prixRemise).toFixed(2);
                    var prixTTCR = parseFloat(listArticle[tempID].prixTTC).toFixed(2);

                    $('#prix'+tempID).html('<div class="col px-0"><div class="row"> <span>'+ parseFloat(ttc).toFixed(2) +'€ </span> <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'</p></div><div class="row"> <div>P.remisé : <span>'+ prixRemise  +'€</span></div></div></div>');

                } else { // Uniquement remise en %

                    var prixRemise = parseFloat(listArticle[tempID].prixTTC)* (1-(parseFloat(remise)/100));
                    prixRemise = parseFloat(prixRemise).toFixed(2);
                    var prixTTCR = parseFloat(listArticle[tempID].prixTTC).toFixed(2);
                    $('#prix'+tempID).html('<div class="col px-0"><div class="row"> '+ prixTTCR +'€  <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'</p></div><div class="row"> <div>P.remisé : '+ prixRemise  +'€</div></div></div>');
                }
                
            }else if (parseFloat(remise) > 0) {
                if( prixArbitraire > 0){ // € et prix arbitraire

                    var ttc = parseFloat(prixArbitraire*(1+parseFloat(listArticle[tempID].tva/100))).toFixed(2);
                    var prixRemise = (prixArbitraire - parseFloat(remise))*(1+parseFloat(listArticle[tempID].tva/100));
                    prixRemise = parseFloat(prixRemise).toFixed(2);
                    var prixTTCR = parseFloat(listArticle[tempID].prixTTC).toFixed(2);
                    $('#prix'+tempID).html('<div class="col px-0"><div class="row"><span>'+ parseFloat(ttc).toFixed(2) +'€</span>  <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'€</p></div><div class="row"> <div>P.remisé : <span>'+ prixRemise  +'€</span></div></div></div>');
                }
                else { // Uniquement remise en €
                    var prixRemise = (parseFloat(listArticle[tempID].prixHT) - parseFloat(remise))*(1+parseFloat(listArticle[tempID].tva/100));
                    prixRemise = parseFloat(prixRemise).toFixed(2);
                    var prixTTCR = parseFloat(listArticle[tempID].prixTTC).toFixed(2);
                    $('#prix'+tempID).html('<div class="col px-0"><div class="row"> '+ prixTTCR +'€  <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'€</p></div><div class="row"> <div>P.remisé : '+ prixRemise  +'€</div></div></div>');
                }
                
            }
            else {
                if( prixArbitraire > 0){ // prix arbitraire
                    if (temp == 0)
                        var ttc = parseFloat(prixArbitraire*(1+parseFloat(listArticle[tempID].tva/100))).toFixed(2);
                    else 
                        var ttc = (prixArbitraire*(1+listArticle[tempID].tva/100)).toFixed(2);
                    $('#prix'+tempID).html('<span>'+ ttc + '€</span>');
                }else{
                    $('#prix'+tempID).html(listArticle[tempID].prixTTC + '€');
                }
            }
        }
        else{
            minifiedListArticle[tempID].remise = "0";
            listArticle[tempID].remise = "0";
            if( prixArbitraire > 0){ // prix arbitraire
                var ttc = parseFloat(prixArbitraire*(1+parseFloat(listArticle[tempID].tva/100))).toFixed(2);
                $('#prix'+tempID).html('<span>'+ttc + '€</span>');
            }else{
                $('#prix'+tempID).html(listArticle[tempID].prixTTC + '€');
            }
        }
        updateTotal();
        $('#remiseValue').val('0');
    }

    function validPrixArbitraire(){
        var prixArbitraire = $('#prixArbitraireValue').val();
        var input = $('input[name="Valuettc-ht"]:checked').val() || '';
        var temp = 0;
        if(parseFloat(prixArbitraire)>0){
            if (input == "TTC" || input == '') {
                minifiedListArticle[tempID].prixArbitraire = (prixArbitraire / (1+ listArticle[tempID].tva/100)).toFixed(3);
                listArticle[tempID].prixArbitraire = (prixArbitraire / (1+ listArticle[tempID].tva/100)).toFixed(3);
            } else if (input == "HT") {
                minifiedListArticle[tempID].prixArbitraire = prixArbitraire;
                listArticle[tempID].prixArbitraire = prixArbitraire;
                temp = 1;
            }
        }else{

            minifiedListArticle[tempID].prixArbitraire = "0";
            listArticle[tempID].prixArbitraire = "0";
        }
        validRemise(true);
        updateTotal();
        $('#prixArbitraireValue').val('0');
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

    function changeQuantite(id,act){
        var quantite = listArticle[id].quantite;
        if(act == "plus"){
            quantite ++;
        }
        else if ( act == "moins"){
            quantite--;
        }

        listArticle[id].quantite = quantite;
        minifiedListArticle[id].quantite = quantite;
        if(listArticle[id].Qinit - quantite >= 0 || listArticle[id].type == 'Service'){
            $('#quantite'+id).html(quantite);
        }
        else {
            $('#quantite'+id).html(quantite+' <span class="d-inline-block" data-toggle="tooltip" title="Stock disponible: '+ listArticle[id].Qinit +'"><img  class="rounded" src="./img/alert.png"/></span>');
        }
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
        if(document.getElementById('customerID').value > 0 ){
            showInfo('AutoLoading', 'verifyclient.php', 'txtClient', document.getElementById('customerID').value);

        }


        // Fin init taille text + fnc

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
                        minifiedListArticle[tempKey] = {'id':idFromAddArticle, 'quantite':0, 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1'};

                        var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
                        var newRow   = tableRef.insertRow(tableRef.rows.length);
                        var newCell  = newRow.insertCell(0);
                        var div = document.createElement("div");
                        div.innerHTML ='<div id="designation'+ tempKey +'">'+ $('#designation').val()+'</div>';
                        div.style.width = '200px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(1);
                        var div = document.createElement("div");
                        div.innerHTML = '<div id="prix'+ tempKey +'">'+ $('#prixTTC').val() +'€</div>';
                        div.style.width = '150px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(2);
                        var div = document.createElement("div");
                        div.innerHTML = '<div class="row justify-content-center" id="quantite'+ tempKey +'">1 </div>';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(3);
                        var div = document.createElement("div");
                        div.innerHTML = '<button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ tempKey +',\'plus\')">+</button> <button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ tempKey +',\'moins\')">-</button> <button type="button" class="btn btn-outline-danger btn-rounded blue" data-toggle="modal" data-target="#remiseModal" onclick="RemiseLoadModal(this,'+ tempKey +')">%</button> <button type="button" class="btn btn-outline-danger btn-rounded green" data-toggle="modal" data-target="#prixArbitraireModal" onclick="prixArbitraire(this,'+ tempKey +')">€</button> <button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#commentaireModal" onclick="commentEvent(this,'+ tempKey +')">...</button> <button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ tempKey +')">x</button>';
                        newCell.appendChild(div);
                        changeQuantite(tempKey, "plus");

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
                        var val = parseFloat($('#TVAFamilleInc').val());

                        if( val >= 1){
                           val = val / 100;
                        }
                        $('#famille').append('<option data-attrtva="'+val+'" value="'+idFamilleFix+'">'+$('#designationFamilleInc').val()+'</option>'); 
                        $('#familleInc').append('<option data-attrtva="'+val+'" value="'+idFamilleFix+'">'+$('#designationFamilleInc').val()+'</option>'); 
                        $('#modalAjoutFamille').modal('toggle');
                        $('#designationFamilleInc').val('');
                        $('#TVAFamilleInc').val('0');
                   }
                });
            }
        });

        $("#addClientForm").validate({
            rules :{
                nom : "required",
                prenom : "required",
                tel : "required",
                adresse : "required",
                cp : "required",
                ville : "required",
            },
            messages: {
                nom : "*",
                prenom : "*",
                tel : "*",
                adresse : "*",
                cp : "*",
                ville : "*",
            },
            submitHandler : function (form) {
                    $.ajax({
                       url : 'php/sav/addClient.php',
                       type : 'POST',
                       data : $(form).serialize(),
                       dataType : 'json',
                       success : function(code_html, statut){
                        console.log(code_html);
                        showInfo(code_html, 'verifyclient.php', 'txtClient', code_html);
                        $('#customerID').val(code_html);
                        $('#modifClientBtn').val(code_html);
                       },

                       error : function(resultat, statut, erreur){
                         console.log('error');
                       },
                       complete : function(resultat, statut){
                           $('#telcli').val($('#tel').val());
                            $('#addClientModal').modal('toggle');
                            $('#nom').val('');
                            $('#prenom').val('');
                            $('#tel').val('');
                            $('#adresse').val('');
                            $('#cp').val('');
                            $('#ville').val('');
                            $('#email').val('');
                       }
                    });
            }
        });
        $("#articleIncForm").validate({
            rules :{
                designation : "required",
                type : "required",
                famille : "required",
            },
            messages: {
                designation : "Choissisez un nom",
                type : "Selectionnez le type d'article",
                famille : "Selectionnez une famille d'article",
            },
            submitHandler : function (form) {
                
                 var idFromAddArticle = -1;
                    $.ajax({
                       url : 'php/tableArticle/addArticleIncomplet.php',
                       type : 'POST',
                       data : $(form).serialize(),
                       dataType : 'json', 
                       success : function(code_html, statut){
                        console.log(code_html);
                        idFromAddArticle = code_html;
                        
                        listArticle[tempKey] = {'id':idFromAddArticle, 'prixTTC':0, 'quantite':0, 'Qinit': 0, 'type':$('#type').val(), 'remise':"0", 'prixHT':0, 'tva':$('#TVA').val(), 'designation':$('#designation').val(), 'commentaire':'', 'prixAchat': 0, 'prixArbitraire':'-1', 'complet' : 0};
                        minifiedListArticle[tempKey] = {'id':idFromAddArticle, 'quantite':0, 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1'};

                        var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
                        var newRow   = tableRef.insertRow(tableRef.rows.length);
                        var newCell  = newRow.insertCell(0);
                        var div = document.createElement("div");
                        div.innerHTML ='<div id="designation'+ tempKey +'">'+ $('#designationInc').val()+'</div>';
                        div.style.width = '200px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(1);
                        var div = document.createElement("div");
                        div.innerHTML = '<div id="prix'+ tempKey +'">-</div>';
                        div.style.width = '150px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(2);
                        var div = document.createElement("div");
                        div.innerHTML = '<div class="row justify-content-center" id="quantite'+ tempKey +'"> - </div>';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(3);
                        var div = document.createElement("div");
                        div.innerHTML = '<button  type="button" class="btn btn-outline-danger btn-rounded mr-2" style="width=50px" value="'+idFromAddArticle+'" id="completerArticle" data-tempKey="'+tempKey+'" >Completer l\'article</button><button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ tempKey +')">x</button>';
                        newCell.appendChild(div);

                        $(this).val('');
                        updateTotal();
                        tempKey++;
                       },

                       error : function(resultat, statut, erreur){
                         console.log('error');
                       },
                       complete : function(resultat, statut){
                            $('#newIncompleteArticleModal').modal('toggle');
                            $('#designation').val('');
                            $('#type').val('');
                            $('#famille').val('');
                            $('#TVA').val('');
                       }
                    });
            }
        });
    });
    // FIN initialisation des formulaires

    $(function () {
        $(".cli").autocomplete({
            source: "search.php",
            minLength: 1,
            select: function (event, ui) {
                showInfo(ui.item.value, 'verifyclient.php', 'txtClient', ui.item.id);
                document.getElementById('customerID').value = ui.item.id;
                $('#modifClientBtn').val(ui.item.id);

            }
        });
    });

    $(function () {
        $(".mach").autocomplete({
            source: "search2.php",
            minLength: 1,
            select: function (event, ui) {
                showInfo(ui.item.value, 'verifymach.php', 'txtMach');
            }

        });
    });
    $(function(){
    $(".articleClass").autocomplete({
                source: "findArticleOnlyForCommande.php",
                minLength: 1,
                select: function (event, ui) {
                    listArticle[tempKey] = {'id':ui.item.id, 'prixTTC':ui.item.prixTTC, 'quantite':0, 'Qinit': ui.item.quantite, 'type':ui.item.type, 'remise':"0", 'prixHT':ui.item.prixHT, 'tva':ui.item.tva, 'designation':ui.item.designation, 'commentaire':'', 'prixAchat': ui.item.prixAchat, 'prixArbitraire':'-1', 'complet' : ui.item.complet };
                    minifiedListArticle[tempKey] = {'id':ui.item.id, 'quantite':"0", 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1'};

                    if(listArticle[tempKey].complet > 0){
                        var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
                        var newRow   = tableRef.insertRow(tableRef.rows.length);
                        var newCell  = newRow.insertCell(0);
                        var div = document.createElement("div");
                        div.innerHTML ='<div id="designation'+ tempKey +'">'+ ui.item.designation+'</div>';
                        div.style.width = '200px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(1);
                        var div = document.createElement("div");
                        div.innerHTML = '<div id="prix'+ tempKey +'">'+ parseFloat(ui.item.prixTTC).toFixed(2).toString() +'€</div>';
                        div.style.width = '150px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(2);
                        var div = document.createElement("div");
                        div.innerHTML = '<div class="row justify-content-center" id="quantite'+ tempKey +'">1 </div>';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(3);
                        var div = document.createElement("div");
                        div.innerHTML = '<button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ tempKey +',\'plus\')">+</button> <button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ tempKey +',\'moins\')">-</button> <button type="button" class="btn btn-outline-danger btn-rounded blue" data-toggle="modal" data-target="#remiseModal" onclick="RemiseLoadModal(this,'+ tempKey +')">%</button> <button type="button" class="btn btn-outline-danger btn-rounded green" data-toggle="modal" data-target="#prixArbitraireModal" onclick="prixArbitraire(this,'+ tempKey +')">€</button> <button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#commentaireModal" onclick="commentEvent(this,'+ tempKey +')">...</button> <button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ tempKey +')">x</button>';
                        newCell.appendChild(div);
                        changeQuantite(tempKey, "plus");
                    } else {

                        var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
                        var newRow   = tableRef.insertRow(tableRef.rows.length);
                        var newCell  = newRow.insertCell(0);
                        var div = document.createElement("div");
                        div.innerHTML ='<div id="designation'+ tempKey +'">'+ ui.item.designation +'</div>';
                        div.style.width = '200px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(1);
                        var div = document.createElement("div");
                        div.innerHTML = '<div id="prix'+ tempKey +'">-</div>';
                        div.style.width = '150px';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(2);
                        var div = document.createElement("div");
                        div.innerHTML = '<div class="row justify-content-center" id="quantite'+ tempKey +'"> - </div>';
                        newCell.appendChild(div);

                        var newCell  = newRow.insertCell(3);
                        var div = document.createElement("div");
                        div.innerHTML = '<button  type="button" class="btn btn-outline-danger btn-rounded mr-2" style="width=50px" value="'+ui.item.id+'" id="completerArticle" data-tempKey="'+tempKey+'"  >Completer l\'article</button><button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ tempKey +')">x</button>';
                        newCell.appendChild(div);
                    }

                    $(this).val('');
                    updateTotal();
                    tempKey++;
                    return false;
    
                }
            });
});

$(document).on('click', '#completerArticle', function(){
    saveTempBtnID(this, $(this).attr('data-tempkey'));

    $('.dynamicCompleteArticle').load('php/tableArticle/modifArticleModalCommande.php?id='+$(this).attr('value'),function(e){
        $('#completeModal').modal({show:true});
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
            },
            submitHandler : function (form) {
                 var idFromAddArticle = -1;
                    $.ajax({
                       url : 'php/tableArticle/completeArticle.php',
                       type : 'POST',
                       data : $(form).serialize(),
                       dataType : 'json', 
                       success : function(code_html, statut){
                        console.log(code_html);
                        idFromAddArticle = code_html;
                        
                       },

                       error : function(resultat, statut, erreur){
                         console.log('error');
                       },
                       complete : function(resultat, statut){
                            $('#completeModal').modal('toggle');
                            validSuppr();

                            listArticle[tempKey] = {'id':idFromAddArticle, 'prixTTC':$('.prixTTCClass2').val(), 'quantite':0, 'Qinit': $('.quantiteClass2').val(), 'type':$('.typeClass2').val(), 'remise':"0", 'prixHT':$('.prixHTClass2').val(), 'tva':$('.TVAClass2').val(), 'designation':$('.designationClass2').val(), 'commentaire':'', 'prixAchat': $('.prixAchatClass2').val(), 'prixArbitraire':'-1', 'complet':1};
                            minifiedListArticle[tempKey] = {'id':idFromAddArticle, 'quantite':0, 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1'};

                            var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
                            var newRow   = tableRef.insertRow(tableRef.rows.length);
                            var newCell  = newRow.insertCell(0);
                            var div = document.createElement("div");
                            div.innerHTML ='<div id="designation'+ tempKey +'">'+ $('.designationClass2').val()+'</div>';
                            div.style.width = '200px';
                            newCell.appendChild(div);

                            var newCell  = newRow.insertCell(1);
                            var div = document.createElement("div");
                            div.innerHTML = '<div id="prix'+ tempKey +'">'+ $('.prixTTCClass2').val() +'€</div>';
                            div.style.width = '150px';
                            newCell.appendChild(div);

                            var newCell  = newRow.insertCell(2);
                            var div = document.createElement("div");
                            div.innerHTML = '<div class="row justify-content-center" id="quantite'+ tempKey +'">1 </div>';
                            newCell.appendChild(div);

                            var newCell  = newRow.insertCell(3);
                            var div = document.createElement("div");
                            div.innerHTML = '<button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ tempKey +',\'plus\')">+</button> <button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ tempKey +',\'moins\')">-</button> <button type="button" class="btn btn-outline-danger btn-rounded blue" data-toggle="modal" data-target="#remiseModal" onclick="RemiseLoadModal(this,'+ tempKey +')">%</button> <button type="button" class="btn btn-outline-danger btn-rounded green" data-toggle="modal" data-target="#prixArbitraireModal" onclick="prixArbitraire(this,'+ tempKey +')">€</button> <button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#commentaireModal" onclick="commentEvent(this,'+ tempKey +')">...</button> <button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ tempKey +')">x</button>';
                            newCell.appendChild(div);
                            changeQuantite(tempKey, "plus");

                            $(this).val('');
                            updateTotal();
                            tempKey++;
                       }
                    });
            }
        });
     });
});


// Fonction de gestion de la modification des info clients

$(document).on('click', '#modifClientBtn', function(){
    if($(this).attr('value') > 0){
        $('.dynamicModalModifClient').load('php/tableClient/modifClientModalAny.php?id='+$(this).attr('value'),function(e){
            $('#modalModifClient').modal('toggle');

        // Initialisation des submits
        $("#modifClientForm").validate({
            rules :{
                nom : "required",
                prenomModif : "required",
                tel : "required",
                ad : "required",
                cp : "required",
                vi : "required"
            },
            messages: {
                nom : "Choissisez un nom",
                prenom : "Choissisez un prénom",
                tel : "Entrez un num. de tel.",
                ad : "*",
                cp : "*",
                vi : "*"
            },
            submitHandler : function (form) {
                    $.ajax({
                       url : 'php/tableClient/modifClientAnyFnc.php',
                       type : 'POST',
                       data : $(form).serialize(),
                       dataType : 'json',
                       success : function(code_html, statut){
                        console.log(code_html);
                        showInfo(code_html, 'verifyclient.php', 'txtClient', code_html);
                        $('#customerID').val(code_html);
                        $('#modifClientBtn').val(code_html);
                       },

                       error : function(resultat, statut, erreur){
                         console.log('error');
                       },
                       complete : function(resultat, statut){

                            $('#modalModifClient').modal('toggle');
                            $('#nomModif').val('');
                            $('#prenomModif').val('');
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
    <div class="page-section container-fluid col-lg-8 mx-auto my-5" id="client_form">
        <?php if(isset($msg)) echo $msg;?>
        <div class="row justify-content-center" > 
            <a class="btn " role="button" href="commandeIndex.php" style="background-color: #A0A0A0; width: 120px; color: white; font-weight: bold; font-size: 20px; margin-right: 35px" >
                <div class="row align-items-center ">
                    <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img">
                    <span  style="color: white; padding-left: 10px;">Retour</span>
                </div> 
            </a>
            <h1 class="">Nouveau bon de commande</h1>
        </div>
        <form method="post" action="newCommande.php" autocomplete="off">
            <div class="row">
                <fieldset class="col-sm border border-dark rounded">
                    <h4>Informations client</h4>
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="col-sm ">
                                <div class="form-row">
                                    <div class="from-group col-md-7">
                                        <label for="telcli">Client<span>*</span></label>
                                        <input autocomplete="new-password"  type="text" name="telcli" id="telcli"
                                            class="form-control cli" placeholder=""
                                            value="<?php echo isset( $currentPageTel) ?  $currentPageTel : '' ?>" required
                                            autofocus />
                                    </div>


                                    <!--BOUTON MODAL NOUVEAU CLIENT --------------------------------------------------->

                                    <div class="form-group col-md-5">
                                        <label for="newcli">&nbsp;</label>
                                        <button type="button" class="btn btn-outline-danger btn-rounded btn-block"
                                            data-toggle="modal" data-target="#addClientModal">Nouveau Client</button>
                                    </div>
                                </div>

                                <!----------------------------------------------------------------------------------->

                                <!-- Modifier Info client btn -->
                                <div class="row" >
                                    <div class="col-md-7" > </div>
                                    <button id="modifClientBtn" type="button" value="-1"  class=" btn btn-outline-danger btn-rounded ">Modifier info client</button>
                                </div>
                                <!-- Fin modif client btn -->

                                <div class="form-row">
                                    <div class="form-group">
                                        <input hidden id="customerID" name="clientID" value="" />
                                        <input hidden id="tarif" name="tarif" value="" />
                                    </div>
                                </div>
                            </div>


                            <div class="col-sm ">
                                <div class="mx-auto col-md-10 my-10">
                                    <label for="telcli">Récapitulatif client</label>

                                    <div class="row">
                                        <div class="group col-md-12" id="txtClient">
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

                            <div class="form-group col-md-3">
                                <label for="newIncompleteArticle">&nbsp;</label>
                                <button type="button" class="btn btn-outline-danger btn-rounded btn-block"
                                    data-toggle="modal" data-target="#newIncompleteArticleModal">Article - sans prix</button>
                            </div>
                        </div>
                        <div class="ml-1 form-group row align-items-baseline">
                        <label for="accompte">Accompte </label>
                            <div class="col-2">
                                <input style="text-align: right;" name="accompte" id="accompte" class="form-control" value="" required />
                            </div>€ 
                            <div class="col-3">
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
                            <div class="col">
                                <p>Accompte indicatif : <span id="accompteIndicatif">0</span>€ (33% du prix)</p>
                            </div>
                    </div>

                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <div class="d-flex justify-content-between">
                                    <label >Récapitulatif</label>
                                    <label id="margeNumLabel"> Marge : 0€</label> 
                                    <label id="totalLabel">Total: 0€</label>
                                </div>
                                <table id="articleTable" class="table ">
                                  <thead class="thead-dark">
                                    <th>Article</th>
                                    <th>Prix TTC</th>
                                    <th>Quantité</th>
                                    <th>Options</th>
                                  </thead>
                                  <tbody class="table-striped">
                                      
                                  </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Fin Article 22/06/20 -->

                    </div>
                </fieldset>
                <div class="row justify-content-between py-0" id="validationButtons">
                    <div class="col-lg-4 mx-auto">
                        <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 "
                            type="submit" name="status" value="0">A compléter</button>
                    </div>
                    <div class="col-lg-4 mx-auto">
                        <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 "
                            type="submit" name="status" value="1" id="completeButton"> Terminer </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!--
--  ZONE MODAL 
--
-->


    <!-- MODAL ------------------------------------------------------------------------->
    <div class="container">
        <div class="modal fade" id="addClientModal" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

                <!-- CONTENU MODAL NOUVEAU CLIENT--------------------------------------------------->

                <div class="modal-content">
                    <form method='post' id="addClientForm">
                        <input type='hidden' name='action' value='addclient' />
                        <div class="modal-header">
                            <h4 class="modal-title">Nouveau client</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <fieldset class="col-sm ">
                                    <h5>Coordonnées du client</h5>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="nom">Nom<span>*</span></label>
                                            <input type="text" name="nom" id="nom" class="form-control "
                                                placeholder="Nom" required autofocus />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="prenom">Prénom<span>*</span></label>
                                            <input type="text" name="prenom" id="prenom" class="form-control "
                                                placeholder="Prénom" required />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tel">Téléphone<span>*</span></label>
                                        <input type="text" name="tel" id="tel" class="form-control"
                                            placeholder="0692123456" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="adresse">Adresse<span>*</span></label>
                                        <input type="text" name="adresse" id="adresse" class="form-control"
                                            placeholder="123 rue Juliette-Dodu" required />
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="cp">Code Postal<span>*</span></label>
                                            <input type="text" name="cp" id="cp" class="form-control"
                                                placeholder="97400" required />
                                        </div>
                                        <div class="form-group col-md-7">
                                            <label for="ville">Ville<span>*</span></label>
                                            <input type="text" name="ville" id="ville" class="form-control"
                                                placeholder="Saint-Denis" required />
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset class="col-sm">
                                    <h5>Informations complémentaires</h5>
                                    <div class="form-group">
                                        <label for="email">E-mail</label>
                                        <input type="text" name="email" id="email" class="form-control"
                                            placeholder="email@email.com" />
                                    </div>
                                    <!--
<div class="form-group">
<label for="numcli">Code Client</label>
<input type="text" name="numcli" id="numcli" class="form-control" placeholder="3040" />
</div>
-->
                                </fieldset>
                            </div>


                        </div>
                        <div class="modal-footer ">
                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 col-lg-3 mx-auto"
                                type="submit">Valider</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>

    <!---------------FIN MODAL CLIENT--------------------->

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

    <!-- Modal remise sur article -->
    <div class="modal fade" id="remiseModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
             <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="remiseModalTitle">Remise sur l'article</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row align-items-center">
                        <div class="col-sm-8">
                            <h6>Choisir la remise.</h6><p> Ajoutez % pour indiquer une remise en pourcentage.</p>
                        </div>
                        <div class="col-sm-4">
                            <input id="remiseValue" class="form-control" value="0" style="background-color: #EAECEE;"></input>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary" data-dismiss="modal" onclick="validRemise(false)" >Valider</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin modal remise sur article -->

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


    <!-- Modal prix Arbitraire sur article -->
    <div class="modal fade" id="prixArbitraireModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
             <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="remiseModalTitle">Changez de prix</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row align-items-center">
                        <div class="col-sm-8">
                            <h6>Entrez un prix.</h6><p> Ce prix remplacera le prix HT uniquement pour ce client. (0 réinitialise le prix)</p>
                        </div>
                        <div class="col-sm-3 pr-1">
                            <input id="prixArbitraireValue" class="form-control" value="0" style="background-color: #EAECEE;"></input>
                        </div>
                        <div class="col-sm-1 px-0">€</div>
                    </div>
                    <div>
                        <div class="row ">
                            <div class="col-sm-5">
                                <h5>Valeurs par défaut :</h5>
                            </div>
                            <div class="col-sm-3 px-0">
                                <p class="py-0 my-0 "> - Achat : <span class="currentValueAchat">1</span>€</p>
                                <p class="py-0 my-0"> - HT : <span class="currentValueHT">2</span>€</p>
                            </div>
                            <div class="col-sm-3 px-0"> 
                                    <form method="post">
                                        <p>
                                        <input type="radio" name="Valuettc-ht" value="TTC" id="InputTTC" /> <label for="medium10-25">Valeur TTC</label><br />
                                        <input type="radio" name="Valuettc-ht" value="HT" id="InputHt"/> <label for="medium15-25">Valeur HT</label><br />
                                        </p>
                                    </form>
                                </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary" data-dismiss="modal" onclick="validPrixArbitraire()" >Valider</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin modal remise sur article -->


    <!-- Modal de modification client -->

    <div class="modal " id="modalModifClient" tabindex="-1" role="dialog" aria-labelledby="modalModifClientLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
                <div class="modal-content dynamicModalModifClient">

                </div>
            </div>
        </div>

    <!-- Fin de modal de modification client -->

    <!-- Modal d'ajout d'article incomplet -->

    <div class="modal fade" id="newIncompleteArticleModal" tabindex="-1" role="dialog" aria-labelledby="newIncompleteArticleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg " role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title"> Ajouter un article - A compléter ultérieurement</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                     <form id="articleIncForm" method="post" >
                        <input type='hidden'  name='action' value='addArticleIncomplet' />
                        <div class="row justify-content-center">
                            <fieldset style="width:90%">
                                <div class="form-row ">
                                    <div class="form-group col-md-12">
                                        <label for="nom">Désignation</label>
                                        <input type="text" name="designation" id="designationInc" class="form-control " tabindex="10" required autofocus />
                                    </div>
                                </div>
                                <div class="form-row ">
                                    <div class="col-md-5" >
                                        <label class="py-0"  for="famille">
                                            Famille d'article 
                                        </label>
                                        <select class="form-control familleClass" name="famille" tabindex="11" id="familleInc" required>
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
                                       <select class="form-control typeClass" name="type" tabindex="12" id="typeInc" required>
                                            <option value="" selected disabled hidden>Choisir un type</option>
                                            <option value="Service">Service</option>
                                            <option value="Materiel">Materiel</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="modal-footer mt-2">
                                    <div class="col-lg-3 mx-auto">
                                        <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " tabindex="20" id="ajouterArticleBtnInc" type="submit">Valider</button>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </form>
                </div>
          </div>
        </div>
    </div>
    <!-- Fin ajout d'article incomplet -->

     <!-- Modal de completion d'article -->

        <div class="modal " id="completeModal" tabindex="-1" role="dialog" aria-labelledby="completeModal" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
                    <div class="modal-content dynamicCompleteArticle">

                    </div>
                </div>
            </div>

        <!-- Fin de modal de completion d'article -->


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
                                            <input type="text" name="designationFamille" id="designationFamilleInc" class="form-control " tabindex="30" required autofocus />
                                        </div>
                                        <div class="col-md-4" > 
                                            <label for="nom">TVA (%)</label>
                                            <input type="text" name="TVAFamille" id="TVAFamilleInc" class="form-control " value="0" tabindex="31" required autofocus />
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-md-auto mx-auto">
                                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " tabindex="32" id="ajouterFamilleBtnInc" type="submit">Valider</button>
                                        </div>
                                    </div>
                                </fieldset>
                        </form>
                    </div>
              </div>
            </div>
        </div>
        <!-- Fin ajout de famille -->
    
</body>

</html>