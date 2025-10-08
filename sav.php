<!DOCTYPE html>

<?php $menustatus = 6; ?>
<html>
<?php require ('./view/header.php');?> <!-- genere header -->
    <title>DEPANN PC - SAV</title>

	<body>
	<script>


$(document).ready(function(){
    var familleSet = $.parseJSON($.ajax({
        url:  'php/sav/reqSAV.php',
        dataType: "json", 
        async: false
    }).responseText);

// Generation de la DataTable qui contient les informations des articles et les boutons

$(document).ready(function() {
    $('#tableSAV').DataTable( {
        data: familleSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
          order: [[ 0, "desc" ]],
        columns: [
            { title: "Numéro de fiche",
            	"data": null,
			     "render": function ( data, type, row ) {
			         return row["num"];
			     }},
            { title: "Etat",
            	"data": null,
			     "render": function ( data, type, row ) {
			         return row["etat"];
			     } },
            { title: "Client",
            	"data": null,
			     "render": function ( data, type, row ) {
			         return row["nom"]+' '+row['prenom'];
			     }},
            { title: "Machine",
            	"data": null,
			     "render": function ( data, type, row ) {
			         return row["marque"]+' '+row['label']+' '+row['couleur'];
			     }},
            { title: "Date de recuperation"},
            { title: "Date de restitution",
            'data':'dateRestitution',
            "render": function(data,type,row){
            	return data;
            } },
            { title: "Date de rendu",
            'data':'dateRendu',
            "render": function(data,type,row){
            	return data;
            } },
            { title: "Options",
            	"data": null,
			     "render": function ( data, type, row ) {
			         return ' <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button><div class="dropdown-menu dropdown-menu-right"><a target="_blank" class="dropdown-item" class="dropdown-menu dropdown-menu-right" href="fpdf/newTemplatePec.php?q='+row['num']+'" >Voir PEC</a><a target="_blank" class="dropdown-item" href="fpdf/newTemplateFacturation.php?q='+row['num']+'" >Voir Restitution</a><button class="btn dropdown-item" onclick="openValid('+row['num']+',1)" >Mail PEC</button><button  class="btn dropdown-item" onclick="openValid('+row['num']+',2)" >Mail Restitution</button><a  class="btn dropdown-item" href="clientInfo.php?id='+ row['numcli'] +'" >Détails Client</a></div></div>';
			     }
            }
        ]});
    });
});


	</script>
		<?php include("menu.php"); ?> 
		<?php 
            require_once('./config/conx.php');

            $bdd = conx_bdd();

			$result = $bdd->query('SELECT * FROM bdsav WHERE etat = "Restitué" OR etat = "cloturé"');

		?>

		<div class="page-section container-fluid col-lg-11 mx-auto my-5">
			<h3>Liste des SAV</h3>
			
            <br>

            <table id="tableSAV" class="display table" width="100%" />


           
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

    	</div>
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