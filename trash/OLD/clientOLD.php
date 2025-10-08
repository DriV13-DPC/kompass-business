<!DOCTYPE html>
<!--
Script "Fiche client"
-->

<?php $menustatus = 3; 

?>
<html>


    <?php require ('./view/header.php');

    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {
            case 'addclient': 
                if ( !empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['tel']) && 
                    !empty($_POST['adresse']) && !empty($_POST['cp']) &&  !empty($_POST['ville']) 
                   ) 
                {
                    $rs = add_client( $_POST['tel'], $_POST['nom'], $_POST['prenom'], $_POST['adresse'], $_POST['cp'],
                                    isset( $_POST['ville'] ) ?   $_POST['ville'] : null , 
                                    isset( $_POST['email'] ) ?   $_POST['email'] : null   ,
                                    isset( $_POST['remise'] ) ?   $_POST['remise'] : null  );
                    
                    if ($rs != false){
                        //pas d'erreur
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>Ajout réussi !</strong> Le client a bien été ajouté au registre.
                                    </div>';
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> Le client n\'a pas été ajouté, vérifier le formulaire.
                                </div>';
                    }
                }
                break; 
                
            case 'deleteclient' : 
                if (isset( $_POST['idclient'] ) ){
                    $sql = 'delete from clients where numcli=:numcli';
                    $stmt = $bdd->prepare($sql);
                    $rs = $stmt->execute(array( ':numcli' => $_POST['idclient'] ) );
                }
                break ; 
            default  : 
                $msg = ' <div class="alert alert-danger alert-dismissible">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>Erreur !</strong> Aucune action spécifiée
                </div>';

        }

    }

    ?>
    <body>
        <script>
            function modifyClient(ref, txt) { //ouvre les derniers enregistrements clients
                ref = ref.toString();
                if (ref == "") {
                    document.getElementById(txt + "" + ref).innerHTML = "";
                    return;
                }
                if (window.XMLHttpRequest) {
                    // code for IE7+, Firefox, Chrome, Opera, Safari
                    xmlhttp = new XMLHttpRequest();
                } else { // code for IE6, IE5
                    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
                }
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById(txt + "" + ref).innerHTML = this.responseText;
                    }
                }
                var nom = document.getElementById("nom" + ref).value;
                var prenom = document.getElementById("prenom" + ref).value;
                var tel = document.getElementById("tel" + ref).value;
                var ad = document.getElementById("ad" + ref).value;
                var cp = document.getElementById("cp" + ref).value;
                var vi = document.getElementById("vi" + ref).value;
                var mail = document.getElementById("mail" + ref).value;
                var rem = document.getElementById("rem" + ref).value;
                var id = document.getElementById("id" + ref).value;
                xmlhttp.open("GET", "modifyclient.php?q=" + ref + "&nom=" + nom + "&prenom=" + prenom + "&tel=" + tel + "&ad=" + ad + "&cp=" + cp + "&vi=" + vi + "&mail=" + mail + "&id=" + id + "&rem=" + rem, true);
                xmlhttp.send();
            }
        </script>

        <?php 
            include("menu.php");     
        ?>
        <div class="page-section container-fluid col-lg-6 mx-auto my-5" id="client_form">
            <!--tableau liste client -->
            <?php     
                if (isset($msg)) echo $msg; 
            ?>
            <h3 class="mx-auto">Nouveau Client</h3>
            <form method="post" >
                <input type='hidden'  name='action' value='addclient' />

                <div class="row">
                    <fieldset class="col-sm ">
                        <h4>Coordonnées du client</h4>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="nom">Nom<span>*</span></label>
                                <input type="text" name="nom" id="nom" class="form-control " required autofocus />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="prenom">Prénom<span>*</span></label>
                                <input type="text" name="prenom" id="prenom" class="form-control " required />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="tel">Téléphone<span>*</span></label>
                            <input type="text" name="tel" id="tel" class="form-control" placeholder="069" required />
                        </div>
                        <div class="form-group">
                            <label for="adresse">Adresse<span>*</span></label>
                            <input type="text" name="adresse" id="adresse" class="form-control" required />
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label for="cp">Code Postal<span>*</span></label>
                                <input type="text" name="cp" id="cp" class="form-control" placeholder="974--" required />
                            </div>
                            <div class="form-group col-md-5">
                                <label for="ville">Ville<span>*</span></label>
                                <input type="text" name="ville" id="ville" class="form-control" placeholder="Saint-" required />
                            </div>
                        </div>

                        <h4>Informations complémentaires</h4>
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="email@email.com" />
                        </div>
                        <div class="form-group">
                            <label for="remise">Remise</label>
                            <input type="text" name="remise" id="remise" class="form-control" placeholder="0692123456" />
                        </div>
                    </fieldset>
                </div>
                <div class="col-lg-3 mx-auto">
                    <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Valider</button>
                </div>
            </form>
        </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="client_list">
            <h3>Liste des clients</h3>

            <!-- 05/06/2020 Modifier pour afficher en prioriter des pages contenant peu d'entités par page -->
            <table id="clientTable" class="table tabledata">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">Code client</th>
                        <th scope="col">Numéro</th>
                        <th scope="col">Nom</th>
                        <th scope="col">Prénom</th>
                        <th scope="col">Email</th>
                        <!--<th scope="col">Remise</th>-->
                        <th scope="col">Récapitulatif</th>
                    </tr>
                </thead>
                <?php
            
                $reponse = $bdd->query('SELECT * FROM clients');
                while ($donnees = $reponse->fetch()){
                ?>
                <tr>
                    <th scope="row"><?php echo $donnees['numcli']; ?></th>
                    <td><?php echo $donnees['tel']; ?></td>
                    <td><?php echo $donnees['nom']; ?></td>
                    <td><?php echo $donnees['prenom']; ?></td>
                    <td><?php echo $donnees['email']; ?></td>
                    <!--<td><?php echo $donnees['remise']; ?></td>-->
                    <td>
                        <div class="row">
                            <!--------------BOUTON MODAL SUPPRIMER--------------------->
                            <div class="col-xs-6 text-left">
                                <button type="button" class="btn btn-outline-danger1 btn-rounded btn-block" data-toggle="modal" data-target="#suppr<?php echo $donnees['numcli']; ?>">
                                    Supprimer
                                </button>
                            </div>
                            <!--------------------------------------------------------->


                            <div class="col-xs-6 text-left">
                                <button type="button" class="btn btn-outline-danger1 btn-rounded btn-block" data-toggle="modal" data-target="#modal<?php echo $donnees['numcli']; ?>">
                                    Modifier
                                </button>
                            </div>
                            <div class="col-xs-6 text-right">
                                <a role="button" class="btn btn-outline-danger1 btn-rounded btn-block" href="prise.php?q=<?php echo $donnees['numcli'] ?>">
                                    PEC
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                <div class="modal fade" id="modal<?php echo $donnees['numcli']; ?>" tabindex="-1" role="dialog" aria-labelledby="modal<?php echo $donnees['numcli']; ?>Label" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel"><?php echo $donnees['nom'] . " " . $donnees['prenom']; ?></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="confTxt<?php echo $donnees['numcli']; ?>"></div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="nom<?php echo $donnees['numcli']; ?>">Nom</label>
                                        <input type="text" name="nom<?php echo $donnees['numcli']; ?>" id="nom<?php echo $donnees['numcli']; ?>" class="form-control " placeholder="Nom" value="<?php echo $donnees['nom']; ?>" />
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="prenom<?php echo $donnees['numcli']; ?>">Prénom</label>
                                        <input type="text" name="prenom<?php echo $donnees['numcli']; ?>" id="prenom<?php echo $donnees['numcli']; ?>" class="form-control " placeholder="Prénom" value="<?php echo $donnees['prenom']; ?>" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="tel<?php echo $donnees['numcli']; ?>">Téléphone</label>
                                    <input type="text" name="tel<?php echo $donnees['numcli']; ?>" id="tel<?php echo $donnees['numcli']; ?>" class="form-control" value="<?php echo $donnees['tel']; ?>" />
                                </div>
                                <div class="form-group">
                                    <label for="ad<?php echo $donnees['numcli']; ?>">Adresse</label>
                                    <input type="text" name="ad<?php echo $donnees['numcli']; ?>" id="ad<?php echo $donnees['numcli']; ?>" class="form-control" value="<?php echo $donnees['adresse']; ?>" />
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-3">
                                        <label for="cp<?php echo $donnees['numcli']; ?>">Code Postal</label>
                                        <input type="text" name="cp<?php echo $donnees['numcli']; ?>" id="cp<?php echo $donnees['numcli']; ?>" class="form-control" value="<?php echo $donnees['cp']; ?>" />
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label for="vi<?php echo $donnees['numcli']; ?>">Ville</label>
                                        <input type="text" name="vi<?php echo $donnees['numcli']; ?>" id="vi<?php echo $donnees['numcli']; ?>" class="form-control" value="<?php echo $donnees['ville']; ?>" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="mail<?php echo $donnees['numcli']; ?>">E-mail</label>
                                    <input type="text" name="mail<?php echo $donnees['numcli']; ?>" id="mail<?php echo $donnees['numcli']; ?>" class="form-control" value="<?php echo $donnees['email']; ?>" />
                                </div>
                                <div class="form-group">
                                    <label for="rem<?php echo $donnees['numcli']; ?>">Remise</label>
                                    <input type="text" name="rem<?php echo $donnees['numcli']; ?>" id="rem<?php echo $donnees['numcli']; ?>" class="form-control" value="<?php echo $donnees['remise']; ?>" />
                                </div>
                                <div>
                                    <input type="text" name="id<?php echo $donnees['numcli']; ?>" id="id<?php echo $donnees['numcli']; ?>" hidden value="<?php echo $donnees['numcli']; ?>" />
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                                <button type="button" class="btn btn-primary" onclick="modifyClient(<?php echo $donnees['numcli']; ?>, 'confTxt')">Valider</button>
                            </div>
                        </div>
                    </div>
                </div>



                <!------------------------- MODAL SUPPRIMER---------------------------->


                <div class="modal fade" id="suppr<?php echo $donnees['numcli']; ?>" tabindex="-1" role="dialog" aria-labelledby="modal<?php echo $donnees['numcli']; ?>Label" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <form method='post' > 
                            <input type='hidden'  name='idclient' value='<?= $donnees['numcli'] ?>' />
                            <input type='hidden'  name='action' value='deleteclient' />
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"><?php echo "Etes-vous sûr de vouloir supprimer le client " . $donnees['nom'] . " " . $donnees['prenom']." "."?"; ?></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">non</button>
                                    <button type="submit" class="btn btn-primary" >oui</button>



                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!--------------FIN MODAL SUPPRIMER------------------------------------------>
                <?php
                }
                $reponse->closeCursor();
                ?>
            </table>
        </div>
    </body>

</html>
