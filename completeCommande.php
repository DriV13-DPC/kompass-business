<!DOCTYPE html>
<!--
Script "Modification des devis"
-->

<?php $menustatus = 10; ?>
<html>

<?php require ('./view/header.php'); ?>
<?php 
require_once('./config/conx.php');

$con = conx_bdd();
if(isset($_GET['id'])){
	$q = ($_GET['id']);

    $sql="SELECT * FROM commande WHERE id = '".$q."'";
    $result = $con->query($sql);
    $commande = $result->fetch();
    $commandeID = $commande['id'];

        $idClient = $commande['clientID'];
        $client = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
        $rowcli = $client->fetch();

        $moyenReq = $con->query("SELECT * FROM moyendepaiement ");
        $moyen = $moyenReq->fetchAll();

        $listID = $commande['listID'];
        $newList = getListById_Commande($listID);

        if($newList == 'null') {
            echo '<script> var minifiedListArticle = {};</script>';

        } else {
            echo '<script> var minifiedListArticle = '. $newList .';</script>';
        }


        $jsonList =json_decode( $newList, true ); // Nouvelle version des listes d'articles

        // $jsonList = json_decode($commande['listArticle'],true);
        if(is_null($jsonList) || count($jsonList) == 0 ){
            echo '<script>var completeArticle = {};</script>';
        }
        else{
            $req = 'SELECT * FROM article where id in (';
            foreach ($jsonList as $key => $value) {
                $req = $req.' ' . $value['id'] . ',';
            }
            $req = rtrim($req, ",") . ')';
            $res = $con->query($req);
            $phpListArticleComplete = $res->fetchAll();
            echo '<script>var completeArticle = '. json_encode($phpListArticleComplete). ';</script>';
        }
    }


else {
	echo '<script> var minifiedListArticle = {}; 
		var completeArticle = {}</script>';
}

?>


<script src="js/tableAutomatique.js"></script>

    <script>
	function showInfo(str, link, txt) {
		if (str=="") {
			document.getElementById(txt).innerHTML="";
			return;
		} 
		if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
			xmlhttp=new XMLHttpRequest();
		} else { // code for IE6, IE5
			xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
		}
		xmlhttp.onreadystatechange =function() {
			if (this.readyState==4 && this.status==200) {
				document.getElementById(txt).innerHTML=this.responseText;
			}
		}
		xmlhttp.open("GET",link+"?q="+str,true);
		xmlhttp.send();
	}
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



    $( document ).ready(function() {
	    // Initialisation des variables liées aux articles et initialisation des lignes de la table en fonction de la liste d'articles en bdd 
	    if(!jQuery.isEmptyObject(minifiedListArticle)){
	    	var keysInit = Object.keys(minifiedListArticle);
			var i=0;
		    for ( var keyInit of keysInit){
		    	tempKey = parseInt(keyInit) + 1;
		    	for( i = 0 ; i < completeArticle.length; i++ ) {
					if(completeArticle[i].id == minifiedListArticle[keyInit].id){ 

                        // CAS ARTICLE COMPLET
						
                        listArticle[keyInit] = {'id':completeArticle[i].id, 'prixTTC':minifiedListArticle[keyInit].baseTTC, 'quantite':minifiedListArticle[keyInit].quantite, 'Qinit': completeArticle[i].quantite, 'type':completeArticle[i].type, 'remise':minifiedListArticle[keyInit].remise, 'prixHT':minifiedListArticle[keyInit].baseHT, 'tva':minifiedListArticle[keyInit].baseTVA, 'designation':completeArticle[i].designation, 'commentaire':minifiedListArticle[keyInit].commentaire, 'prixAchat': minifiedListArticle[keyInit].baseAchat, 'prixArbitraire':minifiedListArticle[keyInit].prixArbitraire, 'complet' : minifiedListArticle[keyInit].complet};
                        minifiedListArticle[keyInit].Achat = minifiedListArticle[keyInit].baseAchat;
                        minifiedListArticle[keyInit].HT = minifiedListArticle[keyInit].baseHT;
                        if(minifiedListArticle[keyInit].complet > 0 ){
    						var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
    		                var newRow   = tableRef.insertRow(tableRef.rows.length);
    		                var newCell  = newRow.insertCell(0);
    	                    var div = document.createElement("div");
    	                    div.innerHTML = '<div id="designation'+ keyInit +'">'+ listArticle[keyInit].designation +'<span class="commSpan"> '+minifiedListArticle[keyInit].commentaire+'</span></div>'
    	                    div.style.width = '200px';
    		                newCell.appendChild(div);

    	                    var newCell  = newRow.insertCell(1);
    	                    var div = document.createElement("div");
    	                    div.style.width = '150px';
                            var remise = minifiedListArticle[keyInit].remise;
                            var prixArbitraire = minifiedListArticle[keyInit].prixArbitraire;
    	                    if(parseFloat(listArticle[keyInit].remise) > 0 ){
    		                    if(listArticle[keyInit].remise.includes('%')){
                                    if(prixArbitraire > 0) { // Cas % et Prix Arbitraire
                                        var ttc = prixArbitraire*(1+parseFloat(listArticle[keyInit].tva/100));
                                        var prixRemise = ttc*(1-(parseFloat(remise)/100));
                                        prixRemise = parseFloat(prixRemise).toFixed(2);
                                        var prixTTCR = parseFloat(listArticle[keyInit].prixTTC).toFixed(2);
                                        div.innerHTML = '<div id="prix'+keyInit+'" class="col px-0><div class="col px-0"><div class="row"> <span>'+ parseFloat(ttc).toFixed(2) +'€ </span> <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'</p></div><div class="row"> <div>P.remisé : <span>'+ prixRemise  +'€</span></div></div></div></div>';
                                    } else { // Cas % Uniquement
                                        var prixRemise = parseFloat(listArticle[keyInit].prixTTC)* (1-(parseFloat(remise)/100));
                                        prixRemise = parseFloat(prixRemise).toFixed(2);
                                        var prixTTCdecimal = parseFloat(listArticle[keyInit].prixTTC).toFixed(2);
                                        div.innerHTML = '<div id="prix'+keyInit+'" class="col px-0><div class="col px-0"><div class="row"> '+ prixTTCdecimal +'€  <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'</p></div><div class="row"> <div>P.remisé : '+ prixRemise  +'€</div></div></div></div>';
                                    }
    				            }else{
                                    if(prixArbitraire > 0) { // Cas € et Prix Arbitraire
                                        var ttc = prixArbitraire*(1+parseFloat(listArticle[keyInit].tva/100));
                                        var prixRemise = (prixArbitraire - parseFloat(remise))*(1+parseFloat(listArticle[keyInit].tva/100));
                                        prixRemise = parseFloat(prixRemise).toFixed(2);
                                        var prixTTCR = parseFloat(listArticle[keyInit].prixTTC).toFixed(2);
                                        div.innerHTML = '<div id="prix'+keyInit+'" class="col px-0><div class="col px-0"><div class="row"><span>'+ parseFloat(ttc).toFixed(2) +'€</span>  <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'€</p></div><div class="row"> <div>P.remisé : <span>'+ prixRemise  +'€</span></div></div></div></div>';
                                    } else { // Cas € Uniquement
                                       var prixRemise = (parseFloat(listArticle[keyInit].prixHT) - parseFloat(remise))*(1+parseFloat(listArticle[keyInit].tva/100));
                                        prixRemise = parseFloat(prixRemise).toFixed(2);
                                        var prixTTCdecimal = parseFloat(listArticle[keyInit].prixTTC).toFixed(2);
                                        div.innerHTML ='<div id="prix'+keyInit+'" class="col px-0><div class="col px-0"><div class="row"> '+ prixTTCdecimal +'€  <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'€</p></div><div class="row"> <div>P.remisé : '+ prixRemise  +'€</div></div></div></div>'; 
                                    }
    				            	
    				            }
    				        }
    				        else {
                                if (prixArbitraire > 0 ){// prix arbitraire
                                    var ttc = parseFloat(prixArbitraire*(1+parseFloat(listArticle[keyInit].tva/100))).toFixed(2);
                                     div.innerHTML = '<div id="prix'+ keyInit +'"><span>'+ttc + '€</span></div>';
                                } else {
                                    div.innerHTML = '<div id="prix'+ keyInit +'">'+ listArticle[keyInit].prixTTC +'€</div>';
                                }
    				        }
    	                    newCell.appendChild(div);


    		                var newCell  = newRow.insertCell(2);
    		                var div = document.createElement("div");
    		                if(listArticle[keyInit].Qinit - listArticle[keyInit].quantite >= 0   || listArticle[keyInit].type == 'Service'){
    		                	div.innerHTML = '<div class="row justify-content-center" id="quantite'+ keyInit +'">'+ listArticle[keyInit].quantite +'</div>';
    				        }
    				        else {
    				        	div.innerHTML = '<div class="row justify-content-center" id="quantite'+ keyInit +'">'+ listArticle[keyInit].quantite +'<span class="d-inline-block" data-toggle="tooltip" title="Stock disponible: '+ listArticle[keyInit].Qinit +'"><img  class="rounded" src="./img/alert.png"/></span></div>';
    				        }
    		                newCell.appendChild(div);

    		                var newCell  = newRow.insertCell(3);
    		                var div = document.createElement("div");
    		                div.innerHTML = '<button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ keyInit +',\'plus\')">+</button> <button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ keyInit +',\'moins\')">-</button> <button type="button" class="btn btn-outline-danger btn-rounded blue" data-toggle="modal" data-target="#remiseModal" onclick="RemiseLoadModal(this,'+ keyInit +')"><div class="mx-0 my-0 px-0 py-0">%</div></button> <button type="button" class="btn btn-outline-danger btn-rounded green" data-toggle="modal" data-target="#prixArbitraireModal" onclick="prixArbitraire(this,'+ keyInit +')">€</button> <button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#commentaireModal" onclick="commentEvent(this,'+ keyInit +')">...</button> <button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ keyInit +')">x</button>';
    		                newCell.appendChild(div);
                        }
                        else { 

                            // CAS ARTICLE INCOMPLET
                            
                            var tableRef = document.getElementById('articleTable').getElementsByTagName('tbody')[0];
                            var newRow   = tableRef.insertRow(tableRef.rows.length);
                            var newCell  = newRow.insertCell(0);
                            var div = document.createElement("div");
                            div.innerHTML ='<div id="designation'+ keyInit +'">'+ listArticle[keyInit].designation  +'</div>';
                            div.style.width = '200px';
                            newCell.appendChild(div);

                            var newCell  = newRow.insertCell(1);
                            var div = document.createElement("div");
                            div.innerHTML = '<div id="prix'+ keyInit +'">-</div>';
                            div.style.width = '150px';
                            newCell.appendChild(div);

                            var newCell  = newRow.insertCell(2);
                            var div = document.createElement("div");
                            div.innerHTML = '<div class="row justify-content-center" id="quantite'+ keyInit +'"> - </div>';
                            newCell.appendChild(div);

                            var newCell  = newRow.insertCell(3);
                            var div = document.createElement("div");
                            div.innerHTML = '<button  type="button" class="btn btn-outline-danger btn-rounded mr-2" style="width=50px" value="'+listArticle[keyInit].id+'" id="completerArticle" data-tempKey="'+keyInit+'"  >Completer l\'article</button><button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ keyInit +')">x</button>';
                            newCell.appendChild(div);
                        }
					}
				}
		    }
	    }
        updateTotal();

	    //Fin initialisation table

        // Initialisation des submits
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
                       url : 'php/tableArticle/addArticle.php',
                       type : 'POST',
                       data : $(form).serialize(),
                       dataType : 'json', 
                       success : function(code_html, statut){
                        console.log(code_html);
                        idFromAddArticle = code_html;
                        
                        listArticle[tempKey] = {'id':idFromAddArticle, 'prixTTC':$('#prixTTC').val(), 'quantite':0, 'Qinit': $('#quantite').val(), 'type':$('#type').val(), 'remise':"0", 'prixHT':$('#prixHT').val(), 'tva':$('#TVA').val(), 'designation':$('#designation').val(), 'commentaire':'', 'prixAchat': $('#prixAchat').val(), 'prixArbitraire':'-1'};
                        minifiedListArticle[tempKey] = {'id':idFromAddArticle,'baseHT': $('#prixHT').val(), 'quantite':0, 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1', 'baseTVA':$('#TVA').val(), 'baseTTC': $('#prixTTC').val(), 'baseAchat': $('#prixAchat').val()};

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
                        var val = parseFloat($('#TVAFamille').val());

                        if( val >= 1){
                           val = val / 100;
                        }
                        console.log($('#designationFamille').val());
                        console.log($('#TVAFamille').val());

                        $('#famille').append('<option data-attrtva="'+val+'" value="'+idFamilleFix+'">'+$('#designationFamille').val()+'</option>'); 
                        $('#familleInc').append('<option data-attrtva="'+val+'" value="'+idFamilleFix+'">'+$('#designationFamille').val()+'</option>'); 
                        $('#modalAjoutFamille').modal('toggle');
                        $('#designationFamille').val('');
                        $('#TVAFamille').val('0');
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
                        minifiedListArticle[tempKey] = {'id':idFromAddArticle, 'quantite':0, 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1', 'baseTVA':0, 'baseTTC': 0, 'baseAchat': 0, 'baseHT':0};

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
                        div.innerHTML = '<button  type="button" class="btn btn-outline-danger btn-rounded mr-2" style="width=50px" value="'+idFromAddArticle+'" id="completerArticle" data-tempKey="'+tempKey+'" ">Completer l\'article</button><button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ tempKey +')">x</button>';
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

        listArticle[id].quantite = parseInt(quantite);
        minifiedListArticle[id].quantite = parseInt(quantite);

        if(listArticle[id].Qinit - quantite >= 0  || listArticle[id].type == 'Service'){
            $('#quantite'+id).html(quantite);
        }
        else {
            $('#quantite'+id).html(quantite+' <span class="d-inline-block" data-toggle="tooltip" title="Stock disponible: '+ listArticle[id].Qinit +'"><img  class="rounded" src="./img/alert.png"/></span>');
        }
        updateTotal();
    }$(function(){
    $(".articleClass").autocomplete({
                source: "findArticleOnlyForCommande.php",
                minLength: 1,
                select: function (event, ui) {
                    listArticle[tempKey] = {'id':ui.item.id, 'prixTTC':ui.item.prixTTC, 'quantite':0, 'Qinit': ui.item.quantite, 'type':ui.item.type, 'remise':"0", 'prixHT':ui.item.prixHT, 'tva':ui.item.tva, 'designation':ui.item.designation, 'commentaire':'', 'prixAchat': ui.item.prixAchat, 'prixArbitraire':'-1', 'complet' : ui.item.complet };
                    minifiedListArticle[tempKey] = {'id':ui.item.id, 'quantite':"0", 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1', 'baseTVA' : ui.item.tva, 'baseTTC' : ui.item.prixTTC, 'baseAchat' : ui.item.prixAchat, 'baseHT': ui.item.prixHT};

                    console.log(minifiedListArticle[tempKey]);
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
                        div.innerHTML = '<div id="prix'+ tempKey +'">'+ ui.item.prixTTC +'€</div>';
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


// Gestion des boutons entrée pour valider les différents dialogs.

    $(document).on('keypress','#prixArbitraireValue',function(e){
        if(e.which == 13){
            validPrixArbitraire();
            $('#prixArbitraireModal').modal('toggle');
        }
    });
    $(document).on('keypress','#commentaireValue',function(e){
        if(e.which == 13){
            validCommentaire();
            $('#commentaireModal').modal('toggle');
        }
    });

    $(document).on('keypress','#remiseValue',function(e){
        if(e.which == 13){
            validRemise(false);
            $('#remiseModal').modal('toggle');
        }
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
                            minifiedListArticle[tempKey] = {'id':idFromAddArticle, 'quantite':0, 'remise':"0", 'commentaire':'', 'prixArbitraire':'-1', 'baseTVA' : $('.TVAClass2').val(), 'baseTTC' : $('.prixTTCClass2').val(), 'baseAchat' : $('.prixAchatClass2').val(), 'baseHT': $('.prixHTClass2').val()};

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
                       },

                       error : function(resultat, statut, erreur){
                         console.log('error');
                       },
                       complete : function(resultat, statut){

                            showInfo($('#commandeID').val(), 'verifyCommande.php', 'txtSav');
                            $('#headerClient').text($('#nomModif').val() + ' ' + $('#prenomModif').val());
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

// Changement de client 

var commandeID = -1;

 $(function () {
        $(".cli").autocomplete({
            source: "searchClient.php",
            minLength: 1,
            select: function (event, ui) {
                $('#newClientId').val(ui.item.id);

                commandeID = $('#commandeID').val();

            }
        });
    });


function validChangeClient(){
    if($('#newClientId').val() > 0 ){
        $.ajax({
           url : 'php/commande/changeClientCommande.php',
           type : 'POST',
           data : { 'commandeID' : commandeID,
                    'newClientId' : $('#newClientId').val()
                    },
           success : function(code_html, statut){
            console.log(code_html);
           },

           error : function(resultat, statut, erreur){
             console.log('error');
           },
           complete : function(resultat, statut){

                showInfo(commandeID, 'verifyCommande.php', 'txtSav');
                $('#modifClientBtn').val($('#newClientId').val());
               
                $('#headerClient').text($('#changeClientInput').val());
                $('#changeClientInput').val('');
                $('#newClientId').val('');
                $('#getterId').val('');
           }
        });
    }
}
// Fin de changement de client
</script>

	<body>
		<?php include("menu.php"); ?>
		<div class="row  justify-content-center ">
    		<div class="page-section container-fluid col-8 my-5 mr-0 " style="margin-left: 0px">
    			
                <div class="row ">
                    <h3 class="mx-auto"> 
                        <a class="btn " role="button" href="commandeIndex.php" style="background-color: #A0A0A0; width: 120px; color: white; font-weight: bold; font-size: 20px; margin-right: 0px" ><div class="row align-items-center "> <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img"> <span  style="color: white; padding-left: 10px;">Retour</span> </div> 
                        </a> Modification de la commande : <?php echo 'N°'.$commande['id'] ?> 
                    </h3>
                 </div>
    			<div class="">
    				<form method="post" action="commandeIndex.php">
                        <input type="hidden" name="action" value="modif" />
    					<div class="form-row">
    						<fieldset class="col-sm border border-dark rounded">
    							<div class="col-lg-11 mx-auto">

        							<div class="row" > 
                                        <div class="col-md-1"><label class="mr-2">Client: </label></div>
                                        <div class="col-md-3" id="headerClient"> <?php echo $rowcli['nom'] . ' ' . $rowcli['prenom']; ?></div>

                                        <!-- Modifier Info client btn -->
                                        <button id="modifClientBtn" type="button" value="<?php echo $rowcli['numcli'];?>"  class=" btn btn-outline-danger btn-rounded ">Modifier info client</button>
                                       
                                        <!-- Changer de client BTN -->
                                        <button id="changeClientBtn" type="button" data-toggle="modal" data-target="#modalChangeClient" class=" btn ml-1 btn-outline-danger btn-rounded ">Changer de client</button>

                                    </div>

                                    <div class="form-group">
                                        <label for="commentaire">Commentaire</label>
                                        <textarea name="commentaire" id="commentaire" rows="5" cols="45" style="resize:none;" 
                                            class="form-control" ><?php echo $commande['commentaire'] ?></textarea>
                                        <span class="pull-right label label-default" id="count_message"></span>
                                    </div>
                                    
                                    <!-- Ajout date de commande -->
                                    <div class="form-row ">
                                        <div class="form-group row align-items-baseline pt-2 pb-4">
                                            <div class="col-2">
                                                <label>Date de commande</label>
                                            </div>
                                            <div class="col-3 col-md-3 col-sm-5">
                                                <input class="form-control" id="date" type="date" name="dateCommande" value="<?php echo($commande['dateCommande']); ?>" />
                                            </div>
                                            <div class="col">
                                                <p>- Ceci correspond à la date à laquelle la commande doit avoir lieux.</p>
                                            </div> 
                                        </div>

                                    </div>


    		                        <!-- Ajout d'article -->
    		                        <div class="form-row">
    		                            <div class="form-group col-md-3">
    		                                    <label >Article</label>
    		                                <input type="text" name="article" id="article" class="form-control articleClass" placeholder="Rechercher" autofocus />
    		                                <input hidden  value="" name="jsonListArticle" id="jsonListArticle" />
                                            <input hidden id='tarif' name="tarif" value="" />
                                            <input hidden id='commandeID' name='commandeID' value= "<?php echo $commandeID ?>" >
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
    		                        <div class="form-row">
    	                        		<div class="form-group col-md-12">
    		                                <div class="d-flex justify-content-between">
    		                                    <label >Récapitulatif</label>
                                                <label id="margeNumLabel"> Marge : 0€</label> 
    		                                    <label id="totalLabel">Total: 0€</label>
    		                                </div>
    		                                <table id="articleTable" class="table">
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
    		                        <!-- Fin Article  -->
    							</div>
    						</fieldset>
    					</div>
    				
    					<div class="my-2">
                            <h5>Description du devis</h5>
    						<div id="txtSav">
    							<?php 
                                if ($commandeID > 0 ) {
                                            echo "<div class=\"col\">";
                                            echo "<div class=\"row\">
                                            <strong>Client</strong> :
                                            ";
                                            echo $rowcli['nom'] . " " . $rowcli['prenom'] ."</div>";
                                            echo "<div class=\"row\">
                                            <strong>Numéro de téléphone</strong> :
                                            ";
                                            echo $rowcli['tel'] . "</div>"; 
                                            echo "<div class='row'><strong>Accompte</strong> : ";
                                            echo $commande['accompte'] . " €</div>";
                                            echo "<div class=\"row\">
                                            <strong>Commentaire</strong> :
                                            ";
                                            echo $commande['commentaire'] . "</div></div>";
                                    }
    								else
    								{
    									echo "Aucune info disponible...";
    								}
    							?>
    						</div>
    					</div>
    					<div class="row justify-content-between py-0">
                            <div class="col-lg-3 mx-auto">
                                <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 "
                                    type="submit" name="status" value="0">A compléter</button>
                            </div>
                            <div class="col-lg-3 mx-auto">
                                <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 "
                                    type="submit" name="status" value="1" id="completeButton"> Terminer </button>
                            </div>
                        </div>
    				</form>
    			</div>
    		</div>
        </div>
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
                        <input type='hidden' name='action' value='addArticle' />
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
                                        <select class="form-control familleClass" name="famille" tabindex="11" id="famille">
                                            <option value="" selected disabled hidden>Choisir une famille</option>
                                            <?php 
                                                $listF = $bdd->query('SELECT * FROM famille');
                                                $listFamille = $listF->fetchAll();
                                                foreach ($listFamille as $commande => $famille) {
                                                    echo '<option data-attrtva="'. $famille['tva'] .'" value="'.$famille['id'] . '">'. $famille['designation'] . '</option>';
                                                }
                                            ?>
                                        </select>

                                    </div>
                                    <div class="col-md-1"> </div>
                                    <div class="col-md-4" > 
                                        <label for="type">Type</label>
                                       <select class="form-control typeClass" name="type" tabindex="12" id="type">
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
                                        <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " tabindex="20" id="ajouterArticleBtn"  type="submit">Valider</button>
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
                            <input type='hidden' name='action' value='addFamille' />
                                <fieldset >
                                    <div class="form-row ">
                                        <div class="form-group col-md-8">
                                            <label for="nom">Désignation</label>
                                            <input type="text" name="designationFamille" id="designationFamille" class="form-control " tabindex="30" required autofocus />
                                        </div>
                                        <div class="col-md-4" > 
                                            <label for="nom">TVA (%)</label>
                                            <input type="text" name="TVAFamille" id="TVAFamille" class="form-control " tabindex="31" required autofocus />
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-md-auto mx-auto">
                                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 "  tabindex="32" id="ajouterFamilleBtn"type="submit">Valider</button>
                                        </div>
                                    </div>
                                </fieldset>
                        </form>
                    </div>
              </div>
            </div>
        </div>
        <!-- Fin ajout de famille -->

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


    <!-- Modal de changement de client -->
    <div class="modal " id="modalChangeClient" tabindex="-1" role="dialog" aria-labelledby="modalChangeClientLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
            <div class="modal-content changeClientModal">

                <div class="modal-header">
                    <h5 class="modal-title" id="changeClientModalTitle">Changer de client</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <h6>Choissisez un client depuis la recherche</h6><p>Le choix sera pris en compte dès la validation.</p>
                        </div>
                        <div class="col-sm-5 ui-front pr-1">
                            <input autocomplete="new-password"  type="text" name="newClient" id="changeClientInput"
                                            class="form-control cli" placeholder="Rechercher" tabindex="10" 
                                            value="" required
                                            autofocus />
                            <input hidden  id="newClientId" value="-1" />
                            <input hidden  id="getterId" value="-1"/>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary" data-dismiss="modal" onclick="validChangeClient()" >Valider</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin de modal de chagnement de client -->
	</body>
</html>