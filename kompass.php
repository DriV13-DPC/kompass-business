<!DOCTYPE html>
<!--
Script "Tableau de bord"
-->

<?php $menustatus = 15; 

?>
<html>


    <?php require ('./view/header.php');

    ?>

<script src="js/Chart.bundle.min.js"></script>
<head><link rel="stylesheet" href="./css/own.css" /></head>

<script type="text/javascript">

// variable associés aux graphes

var pieConfig;
var barConfig;
var topArticleConfig;
var segmentTabConfig;
var annee; // correspond à 2 ans en arrière de l'année courante 

// Data des chiffre d'affaire des 4 derniers mois sur 3 années
    var Cdata1 = [];
    var Cdata2 = [];
    var Cdata3 = [];


// Data des Bénéfices des 4 derniers mois sur 3 années
    var Bdata1 = [];
    var Bdata2 = [];
    var Bdata3 = [];

$(document).ready(function(){

    
    $.getJSON("php/stat/ChiffreAffaireBtn.php", changeHeaderInfo);
    $.getJSON("php/stat/BeneficeBtn.php", changeHeaderInfo2);

    $.getJSON("php/stat/BnAcBtwDate.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), filtreWithDate);

    //Initialisation du Pie Graph
    $.getJSON("php/stat/typeBtwDate.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), initPieGraph);


    //Initialisation du Bar Graph
    $.getJSON("php/stat/barGraphData.php", initBarGraph);

    //Init du top article
    $.getJSON("php/stat/TopArticle.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), topArticleInit);

    //Init du top client
    $.getJSON("php/stat/TopClient.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), topClientInit);

    //Init du segment tab
    $.getJSON("php/stat/segmentTable.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), initSegTab);

    // update a la "unselection" 
    $('#filtreDebut').on('blur',updateData);
    $('#filtreFin').on('blur',updateData);

    $('input[name="TopRadio"]:radio' ).change(changeModeTop);
    $('input[name="filtreRadio"]:radio' ).change(changeModeBarGraph);
});

function updateData(){
    if ($("#filtreDebut").val() && $("#filtreFin").val()) {
        $.getJSON("php/stat/BnAcBtwDate.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), filtreWithDate);
        $.getJSON("php/stat/typeBtwDate.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updatePieGraph);
        $.getJSON("php/stat/segmentTable.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updateSegTab);

        if ($('#TopRadioCA').is(":checked")) {
            $.getJSON("php/stat/TopClient.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updateTopClientCA);
            $.getJSON("php/stat/TopArticle.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updatePieGraphArticle);
        } 
        else if ($('#TopRadioBN').is(":checked")) {
            $.getJSON("php/stat/TopArticleBN.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updatePieGraphArticleBN);
            $.getJSON("php/stat/TopClientBN.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updateTopClientBN);
        }
    }
}

function changeModeTop(){
    if ($('#TopRadioCA').is(":checked")) {
        $.getJSON("php/stat/TopArticle.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updatePieGraphArticle);
        $.getJSON("php/stat/TopClient.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updateTopClientCA);
        $.getJSON("php/stat/segmentTable.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updateSegTab);
    } 
    else if ($('#TopRadioBN').is(":checked")) {
        $.getJSON("php/stat/TopArticleBN.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updatePieGraphArticleBN);
        $.getJSON("php/stat/TopClientBN.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updateTopClientBN);
        $.getJSON("php/stat/segmentTableBN.php?dateMin="+$('#filtreDebut').val()+"&dateMax="+$('#filtreFin').val(), updateSegTabBN);
    }
}

function changeModeBarGraph(){
    if ($('#filtreAc').is(":checked")) {
        window.myBar.data.datasets[0].data = Cdata1;
        window.myBar.data.datasets[1].data = Cdata2;
        window.myBar.data.datasets[2].data = Cdata3;

    } else if ($('#filtreBn').is(":checked")) {
        window.myBar.data.datasets[0].data = Bdata1;
        window.myBar.data.datasets[1].data = Bdata2;
        window.myBar.data.datasets[2].data = Bdata3;
    }

    window.myBar.update();

}


function topClientInit(getResult){
    
    for( var i=0; i < getResult.length; i++ ){
        var tableRef = document.getElementById('clientTable').getElementsByTagName('tbody')[0];
        var newRow   = tableRef.insertRow(tableRef.rows.length);

        var newCell  = newRow.insertCell(0);
        var div = document.createElement("div");
        div.innerHTML ='<div>'+ getResult[i]['nom']+'</div>';
        newCell.appendChild(div);

        var newCell  = newRow.insertCell(1);
        var div = document.createElement("div");
        div.innerHTML = '<div>'+ parseFloat(getResult[i]['val']).toFixed(2) +' €</div>';
        newCell.appendChild(div);
    } 

}

function updateTopClientCA(getResult){
    $('#topClientTableTbody').empty();
    $('#clientTableHeader').text('Chiffre d\'affaire');

    for( var i=0; i < getResult.length; i++ ){
        var tableRef = document.getElementById('clientTable').getElementsByTagName('tbody')[0];
        var newRow   = tableRef.insertRow(tableRef.rows.length);

        var newCell  = newRow.insertCell(0);
        var div = document.createElement("div");
        div.innerHTML ='<div>'+ getResult[i]['nom']+'</div>';
        newCell.appendChild(div);

        var newCell  = newRow.insertCell(1);
        var div = document.createElement("div");
        div.innerHTML = '<div>'+ parseFloat(getResult[i]['val']).toFixed(2) +' €</div>';
        newCell.appendChild(div);
    }
}

function updateTopClientBN(getResult){
    console.log("update top client");
    $('#topClientTableTbody').empty();
    $('#clientTableHeader').text('Bénéfices');

    for( var i=0; i < getResult.length; i++ ){
        var tableRef = document.getElementById('clientTable').getElementsByTagName('tbody')[0];
        var newRow   = tableRef.insertRow(tableRef.rows.length);

        var newCell  = newRow.insertCell(0);
        var div = document.createElement("div");
        div.innerHTML ='<div>'+ getResult[i]['nom']+'</div>';
        newCell.appendChild(div);

        var newCell  = newRow.insertCell(1);
        var div = document.createElement("div");
        div.innerHTML = '<div>'+ parseFloat(getResult[i]['val']).toFixed(2) +' €</div>';
        newCell.appendChild(div);
    }
}

function updateSegTabBN(getResult) {
    updateSegTab(getResult,"BN");
}


function updateSegTab(getResult, state="CA"){
    $('#segmentTableTbody').empty();
    if (state=="BN") $('#segmentTableHeader').text('Bénéfices');
    else $('#segmentTableHeader').text('Chiffre d\'affaire');

    for( var i=0; i < getResult.length; i++ ){
        var tableRef = document.getElementById('segmentTable').getElementsByTagName('tbody')[0];
        var newRow   = tableRef.insertRow(tableRef.rows.length);

        var newCell  = newRow.insertCell(0);
        var div = document.createElement("div");
        if (!getResult[i]['segment']) div.innerHTML = '<div><strong>Non attribué</strong></div>'
        else div.innerHTML ='<div><strong>'+ getResult[i]['segment'].toUpperCase() +'</strong></div>';
        newCell.appendChild(div);

        var newCell  = newRow.insertCell(1);
        var div = document.createElement("div");
        div.innerHTML = '<div>'+ parseFloat(getResult[i]['val']).toFixed(2) +' €</div>';
        newCell.appendChild(div);
    }
}


function topArticleInit(getResult){
    var labels = [];
    var data = [];

    for (var key in getResult) {
      if (getResult.hasOwnProperty(key)) {
        labels.push(getResult[key].designation);
        data.push(parseFloat(getResult[key].val).toFixed(2));
      }
    }
    topArticleConfig = {
            type: 'pie',
            data: {
                datasets: [{
                    data: data,
                    backgroundColor: [
                        '#E6F69D',
                        '#AADEA7',
                        '#64C2A6',
                        '#2D87BB',
                        '#008BFF'

                    ],
                    label: 'top 5 articles'
                }],
                labels: labels
            },
            options: {
                responsive: true,
                title: {
                    display: true,
                    position: 'bottom',
                    text: 'Valeurs en €'
                }
            }
        };

    var articleCanvas = document.getElementById('articlePie').getContext('2d');
    window.articlePie = new Chart(articleCanvas, topArticleConfig);
}

function initBarGraph(getResult){


    for (var key in getResult) {
      if (getResult.hasOwnProperty(key)) {
        if(key/4 < 1){
            Cdata1.push(parseFloat(getResult[key][0]).toFixed(2));
            Bdata1.push(parseFloat(getResult[key][1]).toFixed(2));
        }else if(key/4 < 2 ){
            Cdata2.push(parseFloat(getResult[key][0]).toFixed(2));
            Bdata2.push(parseFloat(getResult[key][1]).toFixed(2));
        }else if(key/4 >= 2 ){
            Cdata3.push(parseFloat(getResult[key][0]).toFixed(2));
            Bdata3.push(parseFloat(getResult[key][1]).toFixed(2));
        }
      }
    }
    annee = <?php 
                    $year = date('Y');
                    $y3 =date('Y', strtotime("-2 years", strtotime($year)));
                    echo "'$y3'"; 
                ?>;
    annee = parseInt(annee);

    var color = Chart.helpers.color;
    var barData = {
            labels: [<?php 
                $now = date('F');
                $m3 = date('F', strtotime("-3 months", strtotime($now)));
                $m2 = date('F', strtotime("-2 months", strtotime($now)));
                $m1 = date('F', strtotime("-1 months", strtotime($now)));

                echo "'$m3', '$m2', '$m1', '$now'" ; ?>],
            datasets: [{
                label: annee ,
                backgroundColor: color("#FF632D").alpha(0.5).rgbString(),
                borderColor: "#FF632D",
                borderWidth: 1,
                data: Cdata1
            }, {
                label: annee+1,
                backgroundColor: color("#008BFF").alpha(0.5).rgbString(),
                borderColor: "#008BFF",
                borderWidth: 1,
                data: Cdata2
            }, {
                label: annee+2,
                backgroundColor: color('#2DFF50').alpha(0.5).rgbString(),
                borderColor: '#2DFF50',
                borderWidth: 1,
                data: Cdata3
            }]

        };
    barConfig = {
                type: 'bar',
                data: barData,
                options: {
                    responsive: true,
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        position: 'bottom',
                        text: 'Valeurs en €'
                    }
                }
            }
    var barCanvas = document.getElementById('barChart').getContext('2d');
    window.myBar = new Chart(barCanvas,barConfig);
}

function initPieGraph(getResult){
    var labels = [];
    var data = [];

    for (var key in getResult) {
      if (getResult.hasOwnProperty(key)) {
        labels.push(getResult[key][1]);
        data.push(parseFloat(getResult[key][0]).toFixed(2));
      }
    }
    pieConfig = {
            type: 'pie',
            data: {
                datasets: [{
                    data: data,
                    backgroundColor: [
                        '#FFD500',
                        '#CD5C5C'
                    ],
                    label: 'Répartition articles/services'
                }],
                labels: labels
            },
            options: {
                responsive: true,
                title: {
                    display: true,
                    position: 'bottom',
                    text: 'Valeurs en €'
                }
            }
        };

    var ctx = document.getElementById('pieChart').getContext('2d');
    window.myPie = new Chart(ctx, pieConfig);


}

function initSegTab(getResult) {

    for( var i=0; i < getResult.length; i++ ){
        var tableRef = document.getElementById('segmentTable').getElementsByTagName('tbody')[0];
        var newRow   = tableRef.insertRow(tableRef.rows.length);

        var newCell  = newRow.insertCell(0);
        var div = document.createElement("div");
        if (!getResult[i]['segment']) div.innerHTML = '<div><strong>Non attribué</strong></div>'
        else div.innerHTML ='<div><strong>'+ getResult[i]['segment'].toUpperCase() +'</strong></div>';
        newCell.appendChild(div);

        var newCell  = newRow.insertCell(1);
        var div = document.createElement("div");
        div.innerHTML = '<div>'+ parseFloat(getResult[i]['val']).toFixed(2) +' €</div>';
        newCell.appendChild(div);
    } 
}

function updatePieGraph(getResult){


    var labels = [];
    var data = [];

    for (var key in getResult) {
      if (getResult.hasOwnProperty(key)) {
        labels.push(getResult[key][1]);
        data.push(parseFloat(getResult[key][0]).toFixed(2));
      }
    }

    window.myPie.data.datasets[0].data = data;
    window.myPie.data.labels = labels;
    window.myPie.update();
}

function updatePieGraphArticleBN(getResult){
    var labels = [];
    var data = [];

    $('#topArticleHeader').text('Top 5 des articles (Bénéfices)');

    for (var key in getResult) {
      if (getResult.hasOwnProperty(key)) {
        labels.push(getResult[key].designation);
        data.push(parseFloat(getResult[key].val).toFixed(2));
      }
    }

    window.articlePie.data.datasets[0].data = data;
    window.articlePie.data.labels = labels;
    window.articlePie.update();
}

function updatePieGraphArticle(getResult){

    var labels = [];
    var data = [];

    $('#topArticleHeader').text('Top 5 des articles (Chiffre d\'affaire)');

    for (var key in getResult) {
      if (getResult.hasOwnProperty(key)) {
        labels.push(getResult[key].designation);
        data.push(parseFloat(getResult[key].val).toFixed(2));
      }
    }

    window.articlePie.data.datasets[0].data = data;
    window.articlePie.data.labels = labels;
    window.articlePie.update();
}

//Fonction modificant les tableaux en dessous des btn de séléction de dates
function filtreWithDate(data){
    $('#CaBtwDateStr').text(data[0][0] + ' €');
    $('#BnBtwDateStr').text(data[1][0] + ' €');
    $('#NonEnccaisserBtwDateStr').text(data[2][0] + ' €');
}

//Modifie la ligne n°1 du titre
function changeHeaderInfo(data){
    $('#Cajournalier').text(parseFloat(data[0][0]).toFixed(2) +' €');
    $('#CaHebdo').text(parseFloat(data[1][0]).toFixed(2)+' €');
    $('#CaMensuel').text(parseFloat(data[2][0]).toFixed(2)+' €');
    $('#CaAnnuel').text(parseFloat(data[3][0]).toFixed(2)+' €');
}

//Modifie la ligne N°2 du titre
function changeHeaderInfo2(data){
    $('#Bnjournalier').text(parseFloat(data[0][0]).toFixed(2) +' €');
    $('#BnHebdo').text(parseFloat(data[1][0]).toFixed(2)+' €');
    $('#BnMensuel').text(parseFloat(data[2][0]).toFixed(2)+' €');
    $('#BnAnnuel').text(parseFloat(data[3][0]).toFixed(2)+' €');
}


</script>

    <body style="background-color:#D4D4D4 ">

        <?php 
            include("menu.php");     
        ?>
        <div style="padding-top: 95px" ></div>
        <div class="row justify-content-center">
            <h1>Tableau de bord </h1>
        </div>
        <div class="row justify-content-center">
            <div class="card border-danger mb-3 mx-5 w-75" style="background-color: #E4E4E4" >
                <div class=" card-header text-center mb-3">
                    <h3 id="headerTitle ">Chiffre d'affaire</h3>
                </div>
                <div class="row justify-content-between">
                    <div class="col-2 text-center" style="height: 100px">
                        <h3>Journalier</h3>
                        <h4><span style="color: black;" id="Cajournalier"></span></h4>
                    </div>
                    <div class="col-3 text-center" style="height: 100px">
                        <h3>Hebdomadaire</h3>
                        <h4><span style="color: black;" id="CaHebdo"></span></h4>
                    </div>
                    <div class="col-2 text-center" style="height: 100px">
                        <h3>Mensuel</h3>
                        <h4><span style="color: black;" id="CaMensuel"></span></h4>
                    </div>
                    <div class="col-2 text-center" style="height: 100px">
                        <h3>Annuel</h3>
                        <h4><span style="color: black;" id="CaAnnuel"></span></h4>
                    </div>
                </div>

            </div>

            <div class="card border-danger mb-3 mx-5 w-75"  style="background-color: #E4E4E4" >

                
                <div class=" card-header text-center mb-3" style="border-top: 1px solid rgba(0, 0, 0, 0.125)">
                    <h3 id="subHeaderTitle" >Bénéfices</h2>
                </div>
                <div class="row justify-content-between">
                    <div class="col-2 text-center" style="height: 100px">
                        <h3>Journalier</h3>
                        <h4><span style="color: black;" id="Bnjournalier"></span></h4>
                    </div>
                    <div class="col-3 text-center" style="height: 100px">
                        <h3>Hebdomadaire</h3>
                        <h4><span style="color: black;" id="BnHebdo"></span></h4>
                    </div>
                    <div class="col-2 text-center" style="height: 100px">
                        <h3>Mensuel</h3>
                        <h4><span style="color: black;" id="BnMensuel"></span></h4>
                    </div>
                    <div class="col-2 text-center" style="height: 100px">
                        <h3>Annuel</h3>
                        <h4><span style="color: black;" id="BnAnnuel"></span></h4>
                    </div>
                </div>
            </div> 
        </div>
        <div class="row justify-content-center">
            <div class="card border-danger mb-3 mx-5 w-100" style="background-color: #E4E4E4"  >
                <div class="card-header text-center"><h2>Filtres des statistiques</h2></div>
                <div class="card-body row">
                    <div class="col-12">
                        <div class="row justify-content-center mb-3" >
                            <h5 class="card-title" >Sélectionnez un intervalle</h5>
                        </div>
                        <div class="row justify-content-center" >
                            <div class="card w-50 text-white bg-danger mb-3 mx-5" style="max-width: 18rem;">
                                <div class="card-header">Selectionnez une date de début</div>
                                <div class="card-body">
                                    <div class="row align-items-baseline ml-1"><h5 class="card-title">Du</h5>
                                        <input class="form-control w-75 ml-3" type="date" id="filtreDebut" value="<?php echo date('Y-m-d',  strtotime('first day of +0 month')); ?>" />
                                    </div>
                                </div>
                            </div>

                            <div class="card w-50 text-white bg-danger mb-3 mx-5" style="max-width: 18rem;">
                                <div class="card-header">Selectionnez une date de fin</div>
                                <div class="card-body">
                                    <div class="row align-items-baseline ml-1" ><h5 class="card-title">Au</h5><input class="form-control w-75 ml-3" type="date" id="filtreFin"
                                    value="<?php echo date('Y-m-d',  strtotime('first day of next month')); ?>" /></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="card border-danger">
                            <div class="card-body">
                                <h4 class="card-title text-danger text-center">Chiffre d'affaire</h4>
                                <p class="card-text text-center pb-2"><strong id="CaBtwDateStr"></strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card border-danger">
                          <div class="card-body">
                            <h4 class="card-title text-danger text-center">Bénéfices</h4>
                            <p class="card-text text-center pb-2"><strong id="BnBtwDateStr"></strong></p>
                          </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card border-danger ">
                          <div class="card-body">
                            <h5 class="card-title text-danger text-center"><a href="facturation.php?reg=1" class="btn btn-danger" >Chiffre d'affaire non encaissé</a></h5>
                            <div class="row">
                                <div class="offset-md-4 col-md-4 ">
                                    <p class="card-text text-center"><strong id="NonEnccaisserBtwDateStr"></strong>  </p>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>

                <div class="row mx-2">
                    <div class="col-4 " >
                        <div class="card">
                            <h5 class="card-header text-center">Répartition des ventes par types d'articles</h5>
                          <div class="card-body">
                            <div id="canvas-holder" style="width:100%">
                                <canvas id="pieChart"></canvas>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <h5 id="topArticleHeader" class="card-header text-center">Top 5 des articles (Chiffre d'affaire)</h5>

                          <div class="card-body">
                            <div id="canvas-holder" style="width:100%">
                                <canvas id="articlePie"></canvas>
                            </div>
                          </div>
                        </div>
                    </div>


                    <div class="col-4 px-0"  style="background-color: white;">
                        <table id="clientTable" class="table">
                            <thead class="thead-dark">
                                <th>Client</th>
                                <th id='clientTableHeader'>Chiffre d'affaire</th>
                              </thead>
                            <tbody class="table-striped" id="topClientTableTbody">
                                  
                            </tbody>
                        </table>


                        <div class="row justify-content-around"> 
                            <div class="form-check" style="">
                                <input class="form-check-input" type="radio" name="TopRadio" id="TopRadioCA" value="option2" checked>
                                 <label class="form-check-label" for="TopRadioCA">Chiffre d'affaire</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="TopRadio" id="TopRadioBN" value="option3" >
                                <label class="form-check-label" for="TopRadioBN">Bénéfice</label>
                            </div>

                        </div>


                    </div>
                                        
                    <div class="col-4 px-0"  style="background-color: white; margin: 0.5% 0% 0.5% 0.9%">
                        <table id="segmentTable" class="table">
                            <thead class="thead-dark">
                                <th>Segment</th>
                                <th id='segmentTableHeader'>Chiffre d'affaire</th>
                            </thead>
                            <tbody class="table-striped" id="segmentTableTbody">
                                  
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>
        <div class="row mx-2 justify-content-center">
            <div class="col-11 pr-4 mx-2" >
                <div class="card">
                    <h5 class="card-header text-center">Infos sur 3 annnées. </h5>
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">

                        <label class="btn btn-danger active " for="filtreAc">
                            <input class="form-check-input" type="radio" name="filtreRadio" id="filtreAc" value="option2" checked>
                            <p>Chiffre d'affaire</p>
                        </label>

                        <label class="btn btn-danger  " for="filtreBn">
                            <input class="form-check-input" type="radio" name="filtreRadio" id="filtreBn" value="option3" >
                            <p >Bénéfice</p>
                        </label>

                    </div>
                    <div id="bar-canvas-holder" style="width:100%">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </body>

</html>
