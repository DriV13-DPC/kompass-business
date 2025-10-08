<?php 
require_once('./../../config/conx.php');

$con = conx_bdd();

if(isset($_GET['id'])){
	$q = ($_GET['id']);

    $sql="SELECT * FROM facture WHERE id = '".$q."'";
    $result = $con->query($sql);
    $facture = $result->fetch();
    $idBdsav = $facture['idBdsav'];
    $row = $con->query("SELECT * FROM bdsav WHERE numcli = '$idBdsav'");
    $row = $row->fetch();
    if($row['listArticle'] == 'null') {
    	echo '<script> var minifiedListArticle = {};</script>';

    } else {
   	 	echo '<script> var minifiedListArticle = '. $row['listArticle'] .';</script>';
    }

    $jsonList = json_decode($row['listArticle'],true);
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
<script src="./fncArticle.js"></script>
<script>
    
    $( document ).ready(function() {

        // Initialisation des variables liées aux articles et initialisation des lignes de la table en fonction de la liste d'articles en bdd si le sav contient des articles
        if(!jQuery.isEmptyObject(minifiedListArticle)){
            var keysInit = Object.keys(minifiedListArticle);
            var i=0;
            for ( var keyInit of keysInit){
                tempKey = parseInt(keyInit) + 1;
                for( i = 0 ; i < completeArticle.length; i++ ) {
                    if(completeArticle[i].id == minifiedListArticle[keyInit].id){
                        listArticle[keyInit] = {'id':completeArticle[i].id, 'prixTTC':completeArticle[i].prixTTC, 'quantite':minifiedListArticle[keyInit].quantite, 'Qinit': completeArticle[i].quantite, 'type':completeArticle[i].type, 'remise':minifiedListArticle[keyInit].remise, 'prixHT':completeArticle[i].prixHT, 'tva':completeArticle[i].tva, 'designation':completeArticle[i].designation, 'commentaire':minifiedListArticle[keyInit].commentaire, 'prixAchat': completeArticle[i].prixAchat, 'prixArbitraire':minifiedListArticle[keyInit].prixArbitraire};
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
                                    div.innerHTML = '<div id="prix'+keyInit+' class="col px-0><div class="col px-0"><div class="row"> <span>'+ parseFloat(ttc).toFixed(2) +'€ </span> <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'</p></div><div class="row"> <div>P.remisé : <span>'+ prixRemise  +'€</span></div></div></div></div>';
                                } else { // Cas % Uniquement
                                    var prixRemise = parseFloat(listArticle[keyInit].prixTTC)* (1-(parseFloat(remise)/100));
                                    prixRemise = parseFloat(prixRemise).toFixed(2);
                                    var prixTTCdecimal = parseFloat(listArticle[keyInit].prixTTC).toFixed(2);
                                    div.innerHTML = '<div id="prix'+keyInit+' class="col px-0><div class="col px-0"><div class="row"> '+ prixTTCdecimal +'€  <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'</p></div><div class="row"> <div>P.remisé : '+ prixRemise  +'€</div></div></div></div>';
                                }
                            }else{
                                if(prixArbitraire > 0) { // Cas € et Prix Arbitraire
                                    var ttc = prixArbitraire*(1+parseFloat(listArticle[keyInit].tva/100));
                                    var prixRemise = (prixArbitraire - parseFloat(remise))*(1+parseFloat(listArticle[keyInit].tva/100));
                                    prixRemise = parseFloat(prixRemise).toFixed(2);
                                    var prixTTCR = parseFloat(listArticle[keyInit].prixTTC).toFixed(2);
                                    div.innerHTML = '<div id="prix'+keyInit+' class="col px-0><div class="col px-0"><div class="row"><span>'+ parseFloat(ttc).toFixed(2) +'€</span>  <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'€</p></div><div class="row"> <div>P.remisé : <span>'+ prixRemise  +'€</span></div></div></div></div>';
                                } else { // Cas € Uniquement
                                   var prixRemise = (parseFloat(listArticle[keyInit].prixHT) - parseFloat(remise))*(1+parseFloat(listArticle[keyInit].tva/100));
                                    prixRemise = parseFloat(prixRemise).toFixed(2);
                                    var prixTTCdecimal = parseFloat(listArticle[keyInit].prixTTC).toFixed(2);
                                    div.innerHTML ='<div id="prix'+keyInit+' class="col px-0><div class="col px-0"><div class="row"> '+ prixTTCdecimal +'€  <span class="d-inline-block mx-1"><img  class="rounded blue" src="./img/arrow-down-bold.png"/></span><p>-'+remise+'€</p></div><div class="row"> <div>P.remisé : '+ prixRemise  +'€</div></div></div></div>'; 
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
                        div.innerHTML = '<button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ keyInit +',\'plus\')">+</button> <button type="button" class="btn btn-outline-danger btn-rounded" onclick="changeQuantite('+ keyInit +',\'moins\')">-</button> <button type="button" class="btn btn-outline-danger btn-rounded blue" data-toggle="modal" data-target="#remiseModal" onclick="saveTempBtnID(this,'+ keyInit +')"><div class="mx-0 my-0 px-0 py-0">%</div></button> <button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#prixArbitraireModal" onclick="prixArbitraire(this,'+ keyInit +')">€</button> <button type="button" class="btn btn-outline-danger btn-rounded orange" data-toggle="modal" data-target="#commentaireModal" onclick="commentEvent(this,'+ keyInit +')">...</button> <button type="button" class="btn btn-outline-danger btn-rounded red" data-toggle="modal" data-target="#supprModal" onclick="saveTempBtnID(this,'+ keyInit +')">x</button>';
                        newCell.appendChild(div);
                    }
                }
            }
        }
        updateTotal();

        $('#count_message').html( $('#avisvend').val().length +' / ' + text_max );
        // Fnc de mise a jour de la taille du text
         $("#avisvend").on("keyup",function() {
          var text_length = $('#avisvend').val().length;
          $('#count_message').html(text_length + ' / ' + text_max);
        });
        //Fin initialisation table
    });
    

</script>


<div class="form-group col-md-12">
    <div class="d-flex justify-content-between">
        <label >Récapitulatif</label>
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