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

            if (!empty($_POST['action']) )
            {                           
                $id = $_POST['commandeID'];

                $rs = validCommand($id);

                $clientDataGet = $bdd->query('SELECT c.nom, c.prenom FROM commande b left outer join clients c on b.clientID = c.numcli WHERE b.id = '.$id);
                $clientData = $clientDataGet->fetch();
                if ($rs != false){
                    //pas d'erreur
        ?>
                <div  style="padding-top: 200px">
                        <div class="col-lg-12 mx-3">
                              <div class="row justify-content-center">
                                    <a class="btn " role="button" href="commandeIndex.php" style="background-color: #A0A0A0; width: 276px; color: white; font-weight: bold; font-size: 20px; margin-right: 15px;" >
                                        <div class="row align-items-center ">
                                            <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img">
                                            <span  style="color: white; padding-left: 10px;">Listes des commandes</span>
                                        </div> 
                                    </a>

                                <h2>Numéro de commande : <strong><?php echo $id; ?></strong></h2>

                                    <a class="btn " role="button" href="completedCommande.php" style="background-color: #A0A0A0; width: 300px; color: white; font-weight: bold; font-size: 20px; margin-right: 15px; margin-left: 15px;" >
                                        <div class="row align-items-center ">
                                            <span  style="color: white; padding-left: 10px;">Historique des commandes</span>
                                            <img src="./img/arrow-right.png"  alt="Retour" title="Retour" class="img">
                                        </div> 
                                    </a>
                               </div>
                            <center>
                                <p class="lead mt-2" >
                                    La commande N°<?php echo $id; ?>
                                    de
                                    <strong><?php echo $clientData['nom'] .' '. $clientData['prenom'];?></strong> est effectué.
                                </p>
                                <?php if($_POST['action'] == 'validCmd'){
                                  ?>
                                <?php 
                                } else if ($_POST['action'] == 3){?>
                                  <p>Note: La commande est enregistrée sous le statut <strong>"A Commander"</strong></p>
                                <?php 
                                }   ?>
                                <!-- 
                                <div class="row justify-content-center align-items-baseline">
                                    <a class="btn btn-dark btn-lg" href="fpdf/Devis_ind.php?q=<?php echo $commandeID; ?>" target="_blank" role="button">Imprimer le devis</a>
                                    <button class="btn btn-dark btn-lg mx-3" style="margin-top: 10px" onclick="openValid(<?php echo $commandeID; ?>)" >Envoyer par mail</button>
                            </div> 
                          -->
                         </center>
                    </div>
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