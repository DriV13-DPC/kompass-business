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

			if (!empty($_POST['clientID']) )
			{                           
                $id = $_POST['clientID'];

				$rs = addCommande( $_POST['clientID'], $_POST['commentaire'], $_POST['jsonListArticle'], $_POST['tarif'], $_POST['accompte'], $_POST['methode'], $_POST['status'] );

                $cli = $bdd->query("SELECT * FROM clients WHERE numcli = '$id'") ;
                $clientData = $cli->fetch();
                if ($rs != false){
                    //pas d'erreur
                    $commandeID = $rs;

                    //Ajout des champs utile pour la signature dans JS

                        echo '<script> 
                              var signatory1 = "'.$clientData['nom'].'" ;
                              var signatory2 = "'.$clientData['prenom'].'";
                              var fullname = "'.$clientData['nom'].' '.$clientData['prenom'].'";  
                              var reason = "Bon de commande";
                              </script>';
		?>
            <section id="confirmation">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-10 mx-auto">
                            <center>
                              <div class="row">
                                <a class="btn " role="button" href="commandeIndex.php" style="background-color: #A0A0A0; width: 276px; color: white; font-weight: bold; font-size: 20px; margin-right: 15px; margin-left: 100px;" >
                                    <div class="row align-items-center ">
                                        <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img">
                                        <span  style="color: white; padding-left: 10px;">Listes des commandes</span>
                                    </div> 
                                </a>

                                   <h2>Numéro de commande : <strong><?php echo $commandeID; ?></strong></h2>
                               </div>
                            <p class="lead">
                                La commande N°<?php echo $commandeID; ?>
                                de
                                <strong><?php echo $clientData['nom']; echo " "; echo $clientData['prenom'];?></strong> est ajoutée à la base de donnée.
                            </p>
                            <?php if($_POST['status'] ==0){
                              ?>
                              <p>Note: La commande est enregistrée sous le statut <strong>"A compléter"</strong></p>
                            <?php 
                            } else if ($_POST['status'] == 1){?>
                              <p>Note: La commande est enregistrée sous le statut <strong>"A Commander"</strong></p>
                            <?php 
                            }   ?>
                            </center>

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
</body>

</html>

<script>


var docType = "COM_" + <?php echo $commandeID; ?>; // docType correspond au nom qui sera affiché sur la signature

function pageDependantFunction(){
    $.ajax({
        url: "./php/signature/signCommande.php",
        type : 'POST',
        data : {
            "id" : <?php echo $commandeID; ?>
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

</script>