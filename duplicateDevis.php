<!DOCTYPE html>
<!--
Script "Traitement de prise en charge"
-->

<?php $menustatus = 11; ?>
<?php $beginning = 5000; ?>
<html>
<?php
    require('./view/header.php')
    ?>
<link href="css/scrolling-nav.css" rel="stylesheet">

<body>
    <?php include('menu.php'); ?>

    <?php 
    require_once('./config/conx.php');

    $bdd = conx_bdd();

			if (!empty($_POST['devisID']) )
			{                           
                $id = $_POST['devisID'];

				$rs = duplicateDevis($id);

                
                if ($rs != false){
                    //pas d'erreur
                    $getData = $bdd->query('SELECT clientID FROM devisindependant WHERE id = '.$id);
                    $clientID = $getData->fetch()['clientID'];
                    $cli = $bdd->query("SELECT * FROM clients WHERE numcli = '$clientID'") ;
                    $clientData = $cli->fetch();
                    $devisId = $rs;
		?>
            <section id="confirmation">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <center>
                              <div class="row">
                                <a class="btn " role="button" href="devis.php" style="background-color: #A0A0A0; width: 120px; color: white; font-weight: bold; font-size: 20px; margin-right: 15px; margin-left: 100px;" >
                                    <div class="row align-items-center ">
                                        <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img">
                                        <span  style="color: white; padding-left: 10px;">Devis</span>
                                    </div> 
                                </a>

                                   <h2>Duplication du devis  N°: <strong><?php echo $id; ?></strong> réussit!</h2>
                               </div>
                               <h2 style="margin-top: 100px">Numéro de devis : <strong><?php echo $devisId; ?></strong></h2>
                            <p class="lead">
                                Le devis N°<?php echo $devisId; ?>
                                de
                                <strong><?php echo $clientData['nom']; echo " "; echo $clientData['prenom'];?></strong> est ajouté à la base de donnée.
                            </p>
                            <p> Note : les informations concernant les accomptes ne sont pas dupliquées.</p>
                            </center>
                            <center>
                                <a class="btn btn-dark btn-lg" href="fpdf/Devis_ind.php?q=<?php echo $devisId; ?>" target="_blank" role="button">Imprimer le devis</a>
                                <button class="btn btn-dark btn-lg mx-3" onclick="openValid(<?php echo $devisId; ?>)" >Envoyer par mail</button>
                            </center>
                        </div>
                    </div>
                </div>
            </section>
    <?php 

         }
    } else {

    ?>

    <div>
        Les données entrées sont incorrectes ou non conformes.
        Merci de reessayer.
    </div>

    <?php 

    }

    ?>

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