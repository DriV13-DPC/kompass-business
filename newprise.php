<!DOCTYPE html>
<!--
Script "Traitement de prise en charge"
-->

<?php $menustatus = 1; ?>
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

			if (!empty($_POST['telcli']) && !empty($_POST['codmach']) && !empty($_POST['symptome']) && !empty($_POST['codvend']) && !empty( $_POST['clientID']))
			{
                  //  var_dump('test1');                    
				$telcli = $_POST['telcli'];            
                $id = $_POST['clientID'];

				$cli = $bdd->query("SELECT * FROM clients WHERE numcli = '$id'") ;
				$cliverif = $cli->fetch();

				// if($cliverif['tel'] == $telcli)  // Ancienne condition

                $telcli = $_POST['telcli'];
                if($id > 0)
				{
                    //    var_dump($cliverif);
					$codmach = $_POST['codmach'] ;
					$mach = $bdd->query("SELECT * FROM machines WHERE code = '$codmach'") ;
					$machverif = $mach->fetch();
					if($machverif['code'] == $codmach)
					{
                        //    var_dump($_POST);
						$symptome = $_POST['symptome'] ;
						$mdpwindows = isset($_POST['mdpNULL']) ? NULL : $_POST['mdpWindows'] ;
						$codvend = $_POST['codvend'] ;
						$daterecu = date("Y-m-d G:i:s") ;
						$etat = "PEC";
						$batterie = !empty($_POST['batterie']) ? $_POST['batterie'] : NULL;
						$chargeur = !empty($_POST['chargeur']) ? $_POST['chargeur'] : NULL;
						$acc = isset($_POST['accNULL']) ? NULL : $_POST['acc'] ;
                        if( $_POST['jsonListArticle'] != '' ){
                            $listArticle = $_POST['jsonListArticle'];
                        } else{
                            $listArticle = '{}';
                        }

						$sth = $bdd->prepare("INSERT INTO bdsav ( numcli, daterecup, telcli, codmach, etat, sympt, mdpwindows, codvend, bat, chargeur, accessoire,listArticle, idFacture,listID) VALUES 
                        (:numcli, :daterecu, :telcli, :codmach, :etat, :symptome, :mdpwindows, :codvend , :batterie , :chargeur , :acc , :listArticle, :idFacture, :listID )") ;       
                        $sth->execute(array(':numcli' => $id,
                                            ':daterecu' => $daterecu,
                                            ':telcli' => $_POST['telcli'],
                                            ':codmach' => $_POST['codmach'],
                                            ':etat' => $etat,
                                            ':symptome' => $_POST['symptome'],
                                            ':mdpwindows' => $mdpwindows,
                                            ':codvend' => $codvend,
                                            ':batterie' => $batterie,
                                            ':chargeur' => $chargeur,
                                            ':acc' => $acc,
                                            ':listArticle' => '{}',
                                            ':idFacture' => '0',
                                            ':listID' => '0',
                                            ));
                        $num = $bdd->lastInsertId();

                        $listID = generateArticleList($listArticle, 1);

                        $updateQuery = $bdd->prepare("UPDATE bdsav SET listID = :listID WHERE num = :num");
                        $updateQuery->execute(array(':listID' => $listID ,
                                                    ':num' => $num ));

                        //Ajout des champs utile pour la signature dans JS

                        echo '<script> 
                              var signatory1 = "'.$cliverif['nom'].'" ;
                              var signatory2 = "'.$cliverif['prenom'].'";
                              var fullname = "'.$cliverif['nom'].' '.$cliverif['prenom'].'";  
                              var reason = "Fiche de prise en charge";
                              </script>';

		?>
    <section id="confirmation">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <center>
                       <h2>Numéro de fiche : <strong><?php echo $num; ?></strong></h2>
                    </center>
                    <p class="lead">
                        Prise en charge bien effectué de
                        <strong><?php echo $machverif['marque']; echo " "; echo $machverif['label']; echo " "; echo $machverif['couleur']; ?> </strong>
                        de
                        <strong><?php echo $cliverif['nom']; echo " "; echo $cliverif['prenom'];?></strong>
                        le <i><strong><?php echo date("d/m/Y") ?></strong></i>.
                    </p>
                    <center>
                        <a class="btn btn-dark btn-lg" href="fpdf/newTemplatePec.php?q=<?php echo $num; ?>" target="_blank" role="button">Imprimer fiche</a>
                        <a class="btn btn-secondary btn-lg" href="fpdf/etiquette.php?q=<?php echo $num ?>" target="_blank" role="button">Imprimer étiquette</a>
                    </center>
                    <center>
                         <button class="btn btn-dark btn-lg mx-3" style="margin-top: 10px" onclick="openValid(<?php echo $num; ?>)" >Envoyer par mail</button>
                    </center>
                    <center>
                        <?php 
                            require ('./sigcapture/SigCaptX.php');
                            ?>
                    </center>
                </div>
            </div>
        </div>
    </section>
    <?php
					}
					else
					{
		?>
    <div>
        Il semblerait que le code machine <strong><?php echo $codmach; ?></strong> ne soit pas attribuée.
    </div>
    <div>
        <a href="ordi.php"><button type="button">Nouvelle machine</button></a>
    </div>
    <?php
					}
				}
				else
				{
		?>
    <div>
        Il semblerait que le numéro de téléphone <strong><?php echo $telcli ?></strong> ne soit attribuée à aucun client.
    </div>
    <div>
        <a href="client.php"><button type="button">Nouveau Client</button></a>
    </div>
    <?php
				}
			}
			else
			{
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

var docType = "PEC_" + <?php echo $num; ?>; // docType correspond au nom qui sera affiché sur la signature

function pageDependantFunction(){
    $.ajax({
        url: "./php/signature/signPrise.php",
        type : 'POST',
        data : {
            "id" : <?php echo $num; ?>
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
        sendMail(mailID,'PHPMailer/sendPEC.php', $('#mailComment').val());
    } 
</script>