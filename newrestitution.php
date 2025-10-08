<!DOCTYPE html>
<!--
Script "Envoi fiche de restitution"
-->

<?php $menustatus = 2; ?>
<html>
    <?php require('./view/header.php')?>

    <body>
        <?php include 'menu.php' ?>
        <?php
        require_once('./config/conx.php');

    $bdd2 = conx_bdd();

    if(isset($_GET['clo']))
    {
        $numsav = $_GET['numsav'];
        $etat = 'Restitué';

        // Verification de la date de resitution : 

        $dateRestitution = date('Y-m-d'); // Jour par défaut de restitution : aujourhdui, dans le cas où il n'y a pas eu restitution et la cloture est demandé
        $dateCloture = date('Y-m-d');
        $verifDateRestitutionQuery = $bdd2->query("SELECT dateRestitution FROM bdsav WHERE num = '$numsav'");
        $dateResitutionValue = $verifDateRestitutionQuery->fetch();
        

        if ( !is_null($dateResitutionValue['dateRestitution']) ) { // test si la date de restitution est déjà en base de donnée
            $dateRestitution = $dateResitutionValue['dateRestitution']; // si oui, la date de restitution est conservée
        }

        // $bdd2->query("UPDATE bdsav SET etat = 'cloturé' WHERE num = '$numsav'"); //ancien code

        $temp = $bdd2->query("SELECT avisvend FROM bdsav WHERE num = $numsav ");
        $text = $temp->fetch();
        $text = $text['avisvend'] . " " . strftime("%d/%m/%Y", strtotime($dateCloture)) . " Cloture automatique suite à la fermeture du dossier (Le client n'a pas récupéré dans le délai légal).";

        $sth = $bdd2->prepare("UPDATE bdsav SET 
            etat = :etat,
            dateRestitution = :dateRes,
            dateRendu = :dateRendu,
            avisvend = :comment
            WHERE
            num = :numsav " );

        $newEtat = 'cloturé';

        $sth->execute(array(
            ':etat'=>$newEtat,
            ':numsav' => $numsav,
            ':dateRes' => $dateRestitution,
            ':dateRendu' => $dateCloture,
            ':comment' => $text
        
           ));

        $verif = $bdd2->query("SELECT * FROM bdsav WHERE num = '$numsav'");
        $verif2 = $verif->fetch();
        $idClient = $verif2['numcli'];
        $codmach = $verif2['codmach'];
        $mach = $bdd2->query("SELECT * FROM machines WHERE code = '$codmach'");
        $machverif = $mach->fetch();
        $telcli = $verif2['telcli'];
        $cli = $bdd2->query("SELECT * FROM clients WHERE numcli = '$idClient'");
        $cliverif = $cli->fetch();
        ?> 
        
        <section id="confirmation">
        <div class="page-section container-fluid col-lg-10 mx-auto my-5">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <center>
                        <h2>Numéro de fiche : <strong><?php echo $numsav; ?></strong></h2>
                    </center>
                    <center>
                        <p class="lead">
                            <?php echo $etat == "Restitué" ? 'Cloturation bien effectué de' : 'Machine' ?>
                            <strong>
                                <?php echo $machverif['marque'] . " " . $machverif['label'] . " " . $machverif['couleur']; ?>
                            </strong>
                            de
                            <strong>
                                <?php echo $cliverif['nom'] . " " . $cliverif['prenom'];?>
                            </strong>
                            le
                            <i>
                                <strong>
                                    <?php echo date("d/m/Y") ?>
                                </strong>
                            </i>.
                        </p>
                    </center>
                    <center>
                        <a class="btn btn-dark btn-lg" href="fpdf/newTemplateFacturation.php?q=<?php echo $numsav; ?>" target="_blank" role="button">
                            Imprimer fiche
                        </a>
                             <button class="btn btn-dark btn-lg mx-3"onclick="openValid(<?php echo $numsav; ?>)" >Envoyer par mail</button>
                    </center>
                </div>
            </div>
        </div>
        </section>
        <?php
    }
    else if (isset($_GET['numsav']))
    {
        $numsav = $_GET['numsav'];
        $etat = 'Restitué';
        $dateRendu = date("Y/m/d");
        $bdd2->query("UPDATE bdsav SET etat = '$etat', dateRendu = '$dateRendu' WHERE num = '$numsav'");

        $verif = $bdd2->query("SELECT * FROM bdsav WHERE num = '$numsav'");
        $verif2 = $verif->fetch();

        $idFacture = $verif2['idFacture'];
        $idClient = $verif2['numcli'];
        $codmach = $verif2['codmach'];
        $mach = $bdd2->query("SELECT * FROM machines WHERE code = '$codmach'");
        $machverif = $mach->fetch();
        $telcli = $verif2['telcli'];
        $cli = $bdd2->query("SELECT * FROM clients WHERE numcli = '$idClient'");
        $cliverif = $cli->fetch();

        //Ajout des champs utile pour la signature dans JS

        echo '<script> 
              var signatory1 = "'.$cliverif['nom'].'" ;
              var signatory2 = "'.$cliverif['prenom'].'";
              var fullname = "'.$cliverif['nom'].' '.$cliverif['prenom'].'";  
              var reason = "Facture de restitution";
              </script>';
        ?>
        <section id="confirmation">
            <div class="page-section container-fluid col-lg-10 mx-auto my-5">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <center>
                            <h2>Numéro de fiche : <strong><?php echo $numsav; ?></strong></h2>
                        </center>
                        <center>
                            <p class="lead">
                                <?php echo $etat == "Restitué" ? 'Restitution bien effectué de' : 'Machine' ?>
                                <strong>
                                    <?php echo $machverif['marque'] . " " . $machverif['label'] . " " . $machverif['couleur']; ?>
                                </strong>
                                de
                                <strong>
                                    <?php echo $cliverif['nom'] . " " . $cliverif['prenom'];?>
                                </strong>
                                <?php echo $etat == "pret" ? 'prêt à être rendu ' : '' ?>
                                le
                                <i>
                                    <strong>
                                        <?php echo $dateRendu ?>
                                    </strong>
                                </i>.
                            </p>
                        </center>
                        <center>
                            <a class="btn btn-dark btn-lg" href="fpdf/newTemplateFacturation.php?q=<?php echo $numsav; ?>" target="_blank" role="button">
                                Imprimer fiche
                            </a>
                            <button class="btn btn-dark btn-lg mx-3"  onclick="openValid(<?php echo $numsav; ?>)" >Envoyer par mail</button>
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
    else if( !empty($_POST['numsav']) && !empty($_POST['tarif']) && !empty($_POST['avisvend']) && !empty($_POST['dateRestitution'])  && !empty($_POST['codtech']))
    {
        $numsav = (int)$_POST['numsav'];
        $tarif = $_POST['tarif'];
        $avisvend = $_POST['avisvend'];
        $garanti = !empty($_POST['garanti']) ? $_POST['garanti'] : NULL;
        $raison = !empty($_POST['raison']) ? $_POST['raison'] : NULL;
        $codtech = $_POST['codtech'];
        $listArticle = $_POST['jsonListArticle'];

        $etat = $_POST['action'];

        $verif = $bdd2->query("SELECT * FROM bdsav WHERE num = '$numsav'");
        $verif2 = $verif->fetch(PDO::FETCH_ASSOC);
        
        $idFacture = $verif2['idFacture'];
        $idClient = $verif2['numcli'];
        $codmach = $verif2['codmach'];
        $telcli = $verif2['telcli'];
        $mach = $bdd2->query("SELECT * FROM machines WHERE code = '$codmach'");
        $machverif = $mach->fetch();
        $cli = $bdd2->query("SELECT * FROM clients WHERE numcli = '$idClient'");
        $cliverif = $cli->fetch();

        // print_r($verif2);
        //----- CHAMPS DE SIGNATURE----------------------------

        echo '<script> 
              var signatory1 = "'.$cliverif['nom'].'" ;
              var signatory2 = "'.$cliverif['prenom'].'";
              var fullname = "'.$cliverif['nom'].' '.$cliverif['prenom'].'";  
              var reason = "Facture de restitution";
              </script>';

        //----- FIN CHAMPS DE SIGNATURE----------------------------

        if($verif2['etat'] != "Restitué")
        {
//            $bdd2->query("UPDATE bdsav SET codtech = '$codtech', etat = '$etat',avisvend = '$avisvend', garanti = '$garanti', cause = '$raison', tarif = '$tarif' WHERE num = '$numsav' ");
            if($etat == 'pret'){
                $idFacture = newFacture($numsav);
                $sth = $bdd2->prepare("UPDATE bdsav SET 
                codtech = :codtech, 
                etat = :etat,
                avisvend = :avisvend, 
                garanti = :garanti, 
                cause = :raison, 
                tarif = :tarif,
                dateRestitution = :dateRes,
                listArticle = :listArticle,
                idFacture = :idFacture,
                factureList = :factureList
                WHERE
                num = :numsav ");
               
                $listID = generateFactureFromPEC($listArticle, 0); // Génère la liste associé à la fiche de restitution

                $sth->execute(array(
                                    ':codtech'=>$_POST['codtech'],
                                    ':etat'=>$etat,
                                    ':avisvend'=>$_POST['avisvend'],
                                    ':garanti'=>$garanti,
                                    ':raison'=>$raison,
                                    ':tarif'=> $_POST['tarif'],
                                    ':numsav' => $numsav,
                                    ':dateRes' => $_POST['dateRestitution'],
                                    ':listArticle' => '{}',
                                    ':idFacture' => $idFacture,
                                    ':factureList' => $listID,
                                   ));

                updateSoldeSav($numsav); // Fix de mise a jour du solde si une modif a lieux entre la prise et la fin de restitution

                $articleOutList = json_decode($_POST['jsonListArticle'],true);
                foreach ($articleOutList as $key => $value) {
                    sortieArticle($value['id'],$value['quantite']);
                }

                } 
            else if ( $etat == 'Restitué') {
                if($idFacture <=0 ){
                    $idFacture = newFacture($numsav);
                    $rendu = date('Y-m-d');
                    $sth = $bdd2->prepare("UPDATE bdsav SET 
                    codtech = :codtech, 
                    etat = :etat,
                    avisvend = :avisvend, 
                    garanti = :garanti, 
                    cause = :raison, 
                    tarif = :tarif,
                    dateRestitution = :dateRes,
                    dateRendu = :dateRendu,
                    listArticle = :listArticle,
                    idFacture = :idFacture,
                    factureList = :factureList
                    WHERE
                    num = :numsav " );
                   
                    $listID = generateFactureFromPEC($listArticle, 0); // Génère la liste associé à la fiche de restitution
                    
                    $sth->execute(array(
                                        ':codtech'=>$_POST['codtech'],
                                        ':etat'=>$etat,
                                        ':avisvend'=>$_POST['avisvend'],
                                        ':garanti'=>$garanti,
                                        ':raison'=>$raison,
                                        ':tarif'=> $_POST['tarif'],
                                        ':numsav' => $numsav,
                                        ':dateRes' => $_POST['dateRestitution'],
                                        ':dateRendu' => $rendu,
                                        ':listArticle' => '{}',
                                        ':idFacture' => $idFacture,
                                        ':factureList' => $listID,
                                    
                                       ));
                    
                    updateSoldeSav($numsav); // Fix de mise a jour du solde si une modif a lieux entre la prise et la fin de restitution

                    $articleOutList = json_decode($_POST['jsonListArticle'],true);
                    foreach ($articleOutList as $key => $value) {
                        sortieArticle($value['id'],$value['quantite']);
                    }

                }

                else{
                    $rendu = date('Y-m-d');
                    $sth = $bdd2->prepare("UPDATE bdsav SET 
                    codtech = :codtech, 
                    etat = :etat,
                    avisvend = :avisvend, 
                    garanti = :garanti, 
                    cause = :raison, 
                    tarif = :tarif,
                    dateRestitution = :dateRes,
                    dateRendu = :dateRendu,
                    factureList = :factureList
                    WHERE
                    num = :numsav " );
                   
                    $sth->execute(array(
                                        ':codtech'=>$_POST['codtech'],
                                        ':etat'=>$etat,
                                        ':avisvend'=>$_POST['avisvend'],
                                        ':garanti'=>$garanti,
                                        ':raison'=>$raison,
                                        ':tarif'=> $_POST['tarif'],
                                        ':numsav' => $numsav,
                                        ':dateRes' => $_POST['dateRestitution'],
                                        ':dateRendu' => $rendu,
                                        ':factureList' => '{}'
                                    
                                       ));

                    updateSoldeSav($numsav); // Fix de mise a jour du solde si une modif a lieux entre la prise et la fin de restitution
                        }
                }
        ?>
        <section id="confirmation">
            <div class="page-section container-fluid col-lg-10 mx-auto my-5">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <center>
                            <h2>Numéro de fiche : <strong><?php echo $numsav; ?></strong></h2>
                        </center>

                        <center>
                            <p class="lead">
                                <?php echo $etat == "Restitué" ? 'Restitution bien effectué de' : 'Machine' ?>
                                <strong>
                                    <?php echo $machverif['marque'] . " " . $machverif['label'] . " " . $machverif['couleur']; ?>
                                </strong>
                                de
                                <strong>
                                    <?php echo $cliverif['nom'] . " " . $cliverif['prenom'];?>
                                </strong>
                                <?php echo $etat == "pret" ? 'prêt à être rendu ' : '' ?>
                                le
                                <i>
                                    <strong>
                                        <?php echo date('d-m-Y', strtotime($_POST['dateRestitution'])) ?>
                                    </strong>
                                </i>.
                            </p>
                        </center>
                        <center>
                            <a class="btn btn-dark btn-lg" href="fpdf/newTemplateFacturation.php?q=<?php echo $numsav; ?>" target="_blank" role="button">
                                Imprimer fiche
                            </a>
                            <a class="btn btn-secondary btn-lg" href="sms.php?q=<?php echo $telcli ?>" role="button" target="_blank">
                                Envoyer Message
                            </a>
                        </center>
                        <center>
                             <button class="btn btn-dark btn-lg mx-3" style="margin-top: 10px" onclick="openValid(<?php echo $numsav; ?>)" >Envoyer par mail</button>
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
        <section id="confirmation">
            <div class="page-section container-fluid col-lg-10 mx-auto my-5">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <center>
                            <h2>Numéro de fiche : <strong><?php echo $numsav; ?></strong></h2>
                        </center>
                        <center>
                            <h4>Deja restitué</h4>
                        </center>
                    </div>
                </div>
            </div>
        </section>
        <?php
        }
    }
    else
    {
        ?>
        <section id="confirmation">
            <div class="page-section container-fluid col-lg-10 mx-auto my-5">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <center>
                            <h2>ERREUR</h2>
                        </center>
                    </div>
                </div>
            </div>
        </section>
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

    var docType = 'KOM_'+ <?php echo $idFacture; ?>; 

    function pageDependantFunction(){
        $.ajax({
            url: "./php/signature/signFactureRestitution.php",
            type : 'POST',
            data : {
                "id" : <?php echo $numsav; ?>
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
        sendMail(mailID,'PHPMailer/sendFacturePEC.php', $('#mailComment').val());
    } 
</script>