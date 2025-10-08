var text_max = 1000;
    var prixTotal = {};
    var listArticle = {};
    var tempKey = 0;
    if(!jQuery.isEmptyObject(minifiedListArticle)){
        var tempList = Object.keys(minifiedListArticle);
        tempKey = parseInt(tempList[0]);

    }
    var temp = 0;
    var tempID = 0;
    var listArticle = {};

    //Fonction du tableau d'ajout d'ARTICLE ------------------------------------------------------------------------------------------

    // ajout de la modification automatique de la TVA en fonction du choix de la famille d'article
    $(document).on('change', '.familleClass', (event) => {

            $('.TVAClass').val( event.target.options[event.target.selectedIndex].dataset.attrtva *100);
            $('.TVAvalue').text(event.target.options[event.target.selectedIndex].dataset.attrtva *100);

            if($('.prixAchatClass').val() != '' && $('.prixHTClass').val !='' ){

                var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                $('.prixTTCClass').val(Math.round((T + Number.EPSILON) * 100) / 100);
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
                    $('.margePourcentClass').val(Math.round((MP + Number.EPSILON) * 100) / 100) ;
                }
                var MN = $('.prixHTClass').val() - $('.prixAchatClass').val();
                $('.margeNumClass').val(Math.round((MN + Number.EPSILON) * 100) / 100) ;

                if($('.TVAClass').val() != ''){
                    var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                    $('.prixTTCClass').val(Math.round((T + Number.EPSILON) * 100) / 100);
                }
            }

        }
    });



    $(document).on('change', '.prixAchatClass', function(e) {
        if(e.originalEvent){
            if($('.prixHTClass').val() != '' ){
                var MN = $('.prixHTClass').val() - $('.prixAchatClass').val();
                $('.margeNumClass').val(Math.round((MN + Number.EPSILON) * 100) / 100) ;

                if( $('.prixAchatClass').val() == 0){
                    $('.margePourcentClass').val(100);
                }
                else {
                    var MP = ((($('.prixHTClass').val() - $('.prixAchatClass').val() )/ $('.prixAchatClass').val())) *100 ;
                    $('.margePourcentClass').val(Math.round((MP + Number.EPSILON) * 100) / 100) ;
                }

                if($('.TVAClass').val() != ''){
                    var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                    $('.prixTTCClass').val(Math.round((T + Number.EPSILON) * 100) / 100);
              }
            }
        }
    });

    $(document).on('change', '.prixTTCClass', function(e) {
        if(e.originalEvent){
            if($('.prixAchatClass').val() != '' && $('.TVAClass').val() != ''){
                var HT = $('.prixTTCClass').val() / (1 + ( $('.TVAClass').val() /100 ));
                $('.prixHTClass').val(Math.round((HT + Number.EPSILON) * 100) / 100);

                if($('.prixAchatClass').val() == 0 ) {
                    $('.margePourcentClass').val(100);
                }
                else {
                    var MP = ((($('.prixHTClass').val() - $('.prixAchatClass').val() )/ $('.prixAchatClass').val())) *100 ;
                    $('.margePourcentClass').val(Math.round((MP + Number.EPSILON) * 100) / 100 ) ;
                }

                var MN = $('.prixHTClass').val() - $('.prixAchatClass').val();
                $('.margeNumClass').val(Math.round((MN + Number.EPSILON) * 100) / 100) ;
            }
        }
    });

    $(document).on('change', '.margeNumClass', function(e) {
        if(e.originalEvent){
            if($('.prixAchatClass').val() != '' ){
                var HT = parseFloat($('.margeNumClass').val()) +  parseFloat($('.prixAchatClass').val());
                $('.prixHTClass').val(Math.round((HT + Number.EPSILON) * 100) / 100);

                if($('.prixAchatClass').val() == 0 ) {
                    $('.margePourcentClass').val(100);
                }
                else {
                    var MP = ((($('.prixHTClass').val() - $('.prixAchatClass').val() )/ $('.prixAchatClass').val())) *100 ;
                    $('.margePourcentClass').val(Math.round((MP + Number.EPSILON) * 100) / 100 ) ;
                }

                if($('.TVAClass').val() != ''){
                    var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                    $('.prixTTCClass').val(Math.round((T + Number.EPSILON) * 100) / 100);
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
                $('.prixHTClass').val(Math.round((HT + Number.EPSILON) * 100) / 100 );

                MN = $('.prixHTClass').val() - $('.prixAchatClass').val();
                $('.margeNumClass').val( Math.round((MN + Number.EPSILON) * 100) / 100 );
                if($('.TVAClass').val() != ''){
                    var T = $('.prixHTClass').val() * (1+ $('.TVAClass').val()/100);
                    $('.prixTTCClass').val(Math.round((T + Number.EPSILON) * 100) / 100);
                }
            }
        }
    });
    	
    // FIN Fonction du modal d'ajout d'article ------------------------------------------------------------------------------------------

    function updateTotal(){
        
        var keyList = Object.keys(listArticle);
        var total = 0;
        for (var key of keyList ) {
            if(parseFloat(listArticle[key].remise)>0){
                if(listArticle[key].remise.includes('%')){
                    if(listArticle[key].prixArbitraire > 0 ){ // Cas % et Arbitraire
                        total += parseFloat(listArticle[key].prixArbitraire)*(1+parseFloat(listArticle[key].tva/100))*listArticle[key].quantite*(1-(parseFloat(listArticle[key].remise)/100));
                    }else{ // Cas % Uniquement
                        total += parseFloat(listArticle[key].prixTTC)*listArticle[key].quantite*(1-(parseFloat(listArticle[key].remise)/100)); 
                    }             
                }
                else{
                    if(listArticle[key].prixArbitraire > 0 ){ // Cas € et Arbitraire
                        total += (parseFloat(listArticle[key].prixArbitraire) - parseFloat(listArticle[key].remise))*(1+parseFloat(listArticle[key].tva/100))*listArticle[key].quantite;
                    } else { // Cas € Uniquement
                        total += (parseFloat(listArticle[key].prixHT) - parseFloat(listArticle[key].remise))*(1+parseFloat(listArticle[key].tva/100))*listArticle[key].quantite;
                    }
                } 
            }
            else{
                if(listArticle[key].prixArbitraire > 0 ){ // Arbitraire
                    total += parseFloat(listArticle[key].prixArbitraire)*(1+parseFloat(listArticle[key].tva/100))*listArticle[key].quantite;
                } else { // Cas sans remise ni prix arbitraire
                    total += parseFloat(listArticle[key].prixTTC)*listArticle[key].quantite;
                }
            }
        }
        total = parseFloat(total).toFixed(2);
        $('#totalLabel').text('Total: ' + total+ '€');
        $('#tarif').val(total);
        $("#jsonListArticle").val(JSON.stringify(minifiedListArticle));

    }

    function saveTempBtnID(el, id){
            tempID = id;
            temp = el;
    }

    function prixArbitraire(el,id){
        $('#prixArbitraireValue').val('0');
        saveTempBtnID(el, id);
        $('.currentValueHT').text(listArticle[tempID].prixHT);
        $('.currentValueAchat').text(listArticle[tempID].prixAchat);
    }
    
    function commentEvent(el,id){
        saveTempBtnID(el, id);
        $('#commentaireValue').val(minifiedListArticle[tempID].commentaire);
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

        function validRemise(flag){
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

                    var ttc = prixArbitraire*(1+parseFloat(listArticle[tempID].tva/100));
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

                    var ttc = prixArbitraire*(1+parseFloat(listArticle[tempID].tva/100));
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
                    var ttc = parseFloat(prixArbitraire*(1+parseFloat(listArticle[tempID].tva/100))).toFixed(2);
                    $('#prix'+tempID).html('<span>'+ttc + '€</span>');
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
        console.log(listArticle);
        if(parseFloat(prixArbitraire)>0){
            minifiedListArticle[tempID].prixArbitraire = prixArbitraire;
            listArticle[tempID].prixArbitraire = prixArbitraire;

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

        if(listArticle[id].Qinit - quantite >= 0  || listArticle[id].type == 'Service'){
            $('#quantite'+id).html(quantite);
        }
        else {
            $('#quantite'+id).html(quantite+' <span class="d-inline-block" data-toggle="tooltip" title="Stock disponible: '+ listArticle[id].Qinit +'"><img  class="rounded" src="./img/alert.png"/></span>');
        }
        updateTotal();
    }
    $(function(){
          $(".articleClass").autocomplete({
                source: "findArticle_priseEnCharge.php",
                minLength: 2,
                select: function (event, ui) {
                    listArticle[tempKey] = {'id':ui.item.id, 'prixTTC':ui.item.prixTTC, 'quantite':0, 'Qinit': ui.item.quantite, 'type':ui.item.type, 'remise':"0", 'prixHT':ui.item.prixHT, 'tva':ui.item.tva, 'designation':ui.item.designation, 'commentaire':'', 'prixAchat': ui.item.prixAchat, 'prixArbitraire':'-1'};
                    minifiedListArticle[tempKey] = {'id':ui.item.id, 'quantite':0, 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1'};

                    var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
                    var newRow   = tableRef.insertRow(tableRef.rows.length);
                    var newCell  = newRow.insertCell(0);
                    var div = document.createElement("div");
                    div.innerHTML ='<div id="designation'+ tempKey +'">'+ ui.item.designation+'</div>';
                    div.style.width = '150px';
                    newCell.appendChild(div);

                    var newCell  = newRow.insertCell(1);
                    var div = document.createElement("div");
                    div.innerHTML = '<div id="prix'+ tempKey +'">'+ ui.item.prixTTC +'€</div>';
                    div.style.width = '150px';
                    newCell.appendChild(div);

                    var newCell  = newRow.insertCell(2);
                    var div = document.createElement("div");
                    div.innerHTML = '<div class="row justify-content-center" id="quantite'+ tempKey +'">1 </div>';
                    newCell.appendChild(div);

                    var newCell  = newRow.insertCell(3);
                    var div = document.createElement("div");
                    div.innerHTML = '<button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ tempKey +',\'plus\')">+</button> <button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ tempKey +',\'moins\')">-</button> <button type="button" class="btn btn-outline-danger btn-rounded blue" data-toggle="modal" data-target="#remiseModal" onclick="saveTempBtnID(this,'+ tempKey +')">%</button>  <button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#prixArbitraireModal" onclick="prixArbitraire(this,'+ tempKey +')">€</button>  <button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#commentaireModal" onclick="commentEvent(this,'+ tempKey +')">...</button> <button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ tempKey +')">x</button>';
                    newCell.appendChild(div);
                    changeQuantite(tempKey, "plus");
                    
                    $(this).val('');
                    updateTotal();
                    tempKey++;
                    return false;
    
                }
            });
    });

    $(document).on('click', '#ajouterArticleBtn', function() {
        $.ajax({
           url : 'php/tableArticle/addArticle.php',
           type : 'POST',
           data : 'designation=' +  $('#designation').val() + '&type=' + $('#type').val()+ '&famille=' + $('#famille').val()+ '&prixAchat=' + $('#prixAchat').val()+ '&prixHT=' + $('#prixHT').val()+ '&margePourcent='+ $('#margePourcent').val()+ '&margeNum='+ $('#margeNum').val()+ '&TVA='+ $('#TVA').val()+ '&prixTTC='+ $('#prixTTC').val()+ '&quantite='+ $('#quantite').val(), 
           dataType : 'html', 
           success : function(code_html, statut){
               console.log('sucess: ' + code_html);
           },

           error : function(resultat, statut, erreur){
             console.log('error');
           },
           complete : function(resultat, statut){
                console.log('terminé');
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
    });

    $(document).on('click', '#ajouterFamilleBtn', function() {
        $.ajax({
           url : 'php/tableFamille/addFamille.php',
           type : 'POST',
           data : 'designation=' +  $('#designationFamille').val() + '&tva='+ $('#TVAFamille').val(), 
           dataType : 'html', 
           success : function(code_html, statut){
               console.log('sucess: ' + code_html);
           },

           error : function(resultat, statut, erreur){
             console.log('error');
           },
           complete : function(resultat, statut){
                var val = $('#TVAFamille').val();

                if( val >= 1){
                   val = val / 100;
                }
                
                $('#famille').append('<option data-attrtva="'+val+'" value="'+resultat+'">'+$('#designationFamille').val()+'</option>'); 
                $('#designationFamille').val('');
                $('#TVAFamille').val('');
           }
        });
    });