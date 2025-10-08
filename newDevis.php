<!DOCTYPE html>
<!--
Script "Création de devis"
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

			if (!empty($_POST['clientID']) )
			{                           
                $id = $_POST['clientID'];

				$rs = addDevis( $_POST['clientID'], $_POST['commentaire'], $_POST['jsonListArticle'], $_POST['tarif'], $_POST['accompte'], $_POST['methode']);

                $cli = $bdd->query("SELECT * FROM clients WHERE numcli = '$id'") ;
                $clientData = $cli->fetch();
                //var_dump($clientData);
                if ($rs != false){
                    //pas d'erreur
                    $devisId = $rs;
                    //Ajout des champs utile pour la signature dans JS

                        echo '<script> 
                              var signatory1 = "'.$clientData['nom'].'" ;
                              var signatory2 = "'.$clientData['prenom'].'";
                              var fullname = "'.$clientData['nom'].' '.$clientData['prenom'].'";  
                              var reason = "Devis de '.$clientData['nom'].' '.$clientData['prenom'].'";
                              </script>';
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

                                   <h2>Numéro de devis : <strong><?php echo $devisId; ?></strong></h2>
                               </div>
                            <p class="lead">
                                Le devis N°<?php echo $devisId; ?>
                                de
                                <strong><?php echo $clientData['nom']; echo " "; echo $clientData['prenom'];?></strong> est ajoutée à la base de donnée.
                            </p>
                            </center>
                            <div class="row justify-content-center align-items-baseline">
                                <a class="btn btn-dark btn-lg" href="fpdf/Devis_ind.php?q=<?php echo $devisId; ?>" target="_blank" role="button">Imprimer le devis</a>
                                <button class="btn btn-dark btn-lg mx-3" style="margin-top: 10px" onclick="openValid(<?php echo $devisId; ?>)" >Envoyer par mail</button>
                        </div>

                        <center>
                            <?php 
                                require ('./sigcapture/SigCaptX.php');
                                ?>
                        </center>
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

var docType = "DEV_" + <?php echo $devisId; ?>; // docType correspond au nom qui sera affiché sur la signature

function pageDependantFunction(){
    $.ajax({
        url: "./php/signature/signDevis.php",
        type : 'POST',
        data : {
            "id" : <?php echo $devisId; ?>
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
           }
    })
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

    function openValid(id){
        mailID = id;
        $('#sendModal').modal('toggle');
    }

    function confirmMail(){
        $('#sendModal').modal('toggle');
        sendMail(mailID,'PHPMailer/sendDevis.php', $('#mailComment').val());
    } 
</script>