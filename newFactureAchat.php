<!DOCTYPE html>
<!--
Script "Traitement de facturation d'achat"
-->

<?php $menustatus = 11; ?>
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

			if (!empty($_POST['societeID']) )
			{                           
                $id = $_POST['societeID'];

				$rs = addFactureAchat( $_POST['societeID'], $_POST['commentaire'], $_POST['jsonListArticle']);

        $factureId = $rs;
        $societe = $bdd->query("SELECT * FROM fournisseur WHERE id = '$id'") ;
        $societeData = $societe->fetch();

		?>
            <section id="confirmation">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <center>
                              <div class="row">
                                <a class="btn " role="button" href="factureAchat.php" style="background-color: #A0A0A0; width: 211px; color: white; font-weight: bold; font-size: 20px; margin-right: 15px; margin-left: 100px;" >
                                    <div class="row align-items-center ">
                                        <img src="./img/arrow-left.png"  alt="Retour" title="Retour" class="img">
                                        <span  style="color: white; padding-left: 10px;">Facture d'Achat</span>
                                    </div> 
                                </a>

                                   <h2>Numéro de facture : <strong><?php echo $factureId; ?></strong></h2>
                               </div>
                            <p class="lead">
                                La facture <?php echo $factureId; ?>
                                de
                                <strong><?php echo $societeData['societe'];?></strong> est ajouté à la base de donnée.
                            </p>
                            </center>
                        </div>
                    </div>
                </div>
            </section>
    <?php 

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
