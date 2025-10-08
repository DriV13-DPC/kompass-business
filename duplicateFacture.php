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
    require_once('./config/var_nmclt.php');
    require_once('./config/conx.php');

    $bdd = conx_bdd();

			if (!empty($_POST['idFacture']) )
			{                           
                $id = $_POST['idFacture'];

				$rs = duplicateFacture($id);

                if ($rs != false){
                    //pas d'erreur
                    $cli = $bdd->query("SELECT * FROM clients WHERE numcli = " . $rs[1]) ;
                    $clientData = $cli->fetch();

                    $factureId = $rs[0];
                    $reqIdFacture = $bdd->query("SELECT idFactureIndp FROM facture WHERE id = '$factureId'");
                    $factureDetail = $reqIdFacture->fetch();
		?>
            <section id="confirmation">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-10 mx-auto">
                            <center>
                              <div class="row">
                                <a class="btn " role="button" href="facturation.php" style="background-color: #A0A0A0; width: 125px; color: white; font-weight: bold; font-size: 20px; margin-right: 15px; margin-left: 100px;" >
                                    <div class="row align-items-center ">
                                        <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img">
                                        <span  style="color: white; padding-left: 10px;">Factures</span>
                                    </div> 
                                </a>
                                <h2> Duplication de la facture <?php echo NFAC.'-'.$id; ?> réussi!</h2>
                               </div>
                               <br/>
                               <h2 style="margin-top: 100px">Numéro de facture : <strong><?php echo NFAC.'-'.$factureId; ?></strong></h2>
                            <p class="lead">
                                La facture <?php echo NFAC.'-'.$factureId; ?>
                                de
                                <strong><?php echo $clientData['nom']; echo " "; echo $clientData['prenom'];?></strong> est ajouté à la base de donnée.
                            </p>
                            </center>
                            <center>
                                <a class="btn btn-dark btn-lg" href="fpdf/Facture_ind.php?q=<?php echo $factureDetail['idFactureIndp']; ?>" target="_blank" role="button">Imprimer la facture</a>
                                <button class="btn btn-dark btn-lg mx-3"onclick="openValid(<?php echo $factureDetail['idFactureIndp']; ?>)" >Envoyer par mail</button>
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

    var hasSent = false;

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
        sendMail(mailID,'PHPMailer/sendFactureInd.php', $('#mailComment').val());
    } 
</script>