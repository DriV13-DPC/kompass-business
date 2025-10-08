<!DOCTYPE html>
<!--
Script "Fiche de prise en charge"
@hugomor
Derniere modification : 16/07/2019
-->

<?php $menustatus = 1; 

require_once('./../config/conx.php');

$con = conx_bdd();
?>
<html>
    <?php 
    require ('./view/headerpec.php') //génére header

    ?>
    <link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.10.1/themes/base/minified/jquery-ui.min.css" type="text/css" />

    <script type="text/javascript">
        function showInfo(str, link, txt) {
            if (str == "") {
                document.getElementById(txt).innerHTML = "";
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
                    document.getElementById(txt).innerHTML = this.responseText;
                }
            }
            xmlhttp.open("GET", link + "?q=" + str, true);
            xmlhttp.send();

        }
        $(function() {
            $(".cli").autocomplete({
                source: "search.php",
                minLength: 1
            });
        });
        $(function() {
            $(".mach").autocomplete({
                source: "search2.php",
                minLength: 1
            });
        });

    </script>
    <script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
    <script type="text/javascript" src="http://code.jquery.com/ui/1.10.1/jquery-ui.min.js"></script>

    <body>
        <?php include("menu.php"); ?>

        <div class="page-section container-fluid col-lg-8 mx-auto my-5" id="client_form">
            <h3 class="mx-auto">Prise en Charge</h3>
            <form method="post" action="newprise.php">
                <div class="row">
                    <fieldset class="col-sm border border-dark rounded">
                        <h4>Informations client & machine</h4>
                        <div class="modal-body">
                        <div class="form-row">
                           <div class="col-sm ">
                           <div class="form-row">
                            <div class="from-group col-md-7">
                                <label for="telcli">N° Téléphone du client<span>*</span></label>
                                <input type="text" name="telcli" id="telcli" class="form-control cli" placeholder="0692123456"
                                       onchange="showInfo(this.value, 'verifyclient.php', 'txtClient'); showInfo(this.value, 'recapcli.php', 'recapCli')" 
                                       value="<?php echo isset($_GET['q']) ? $_GET['q'] : '' ?>" required autofocus />
                            </div>


                            <!--BOUTON MODAL NOUVEAU CLIENT --------------------------------------------------->

                            <div class="form-group col-md-5">
                                <label for="newcli">&nbsp;</label>
                                <button type="button" class="btn btn-outline-danger btn-rounded btn-block" 
                                        data-toggle="modal" data-target="#myModal">Nouveau Client</button>
                            </div>
                               </div>
                        
                        <!----------------------------------------------------------------------------------->
                        
                            <div class="form-row">
                            <div class="form-group col-md-7">
                                <label for="codmach">N° de la machine<span>*</span></label>
                                <input type="text" name="codmach" id="codmach" class="form-control mach" placeholder="2700" 
                                       onchange="showInfo(this.value, 'verifymach.php', 'txtMach')" 
                                       value="<?php echo isset($_GET['m']) ? $_GET['m'] : '' ?>" required />
                            </div>

                            <!--BOUTON MODAL NOUVELLE MACHINE---------------------------------------------------->
                            <div class="form-group col-md-5">
                                <label for="newmach">&nbsp;</label>
                                <button type="button" class="btn btn-outline-danger btn-rounded btn-block" 
                                        data-toggle="modal" data-target="#myModal1">Nouvelle Machine</button>
                            </div>
                            <!----------------------------------------------------------------------------------->
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-9">
                                <label for="mdpWindows">Mot de passe Windows</label>
                                <input type="text" name="mdpWindows" id="mdpWindows" class="form-control" required>
                            </div>
                            <div class="form-group col-md-3 my-4">
                                <div class="custom-control custom-checkbox mr-sm-2">
                                    <input type="checkbox" class="custom-control-input" name="mdpNULL" id="mdpNULL" onclick="disabler('mdpWindows')">
                                    <label class="custom-control-label" for="mdpNULL">Aucun</label>
                                </div>
                            </div>
                        </div>
                            </div>
                        

                       <div class="col-sm ">
                        <div class="mx-auto col-md-10 my-10">
                            <label  for="telcli">Récapitulatif client et machine</label>
                            
                            <div class="row">
                                <div class="group col-md-12" id="txtClient">
                                                                    <?php 
                                    if(isset($_GET['q'])) {
                                        $q = ($_GET['q']);

                                        $sql="SELECT * FROM clients WHERE tel = '".$q."'";
                                        $result = $con->query($sql);
                                        $row = $result->fetch();
                                        if ($row['tel'] == $q) {
                                            echo "<div class=\"container\"><div class=\"row\">
                                                                        <strong>Client</strong> :
                                                                        ";
                                            echo $row['nom'] . " " . $row['prenom'] . "</div>";
                                            echo "<div class=\"row\">
                                                                        <strong>Adresse</strong> :
                                                                        ";
                                            echo $row['adresse'] . "</div>";
                                            echo "<div class=\"row\">
                                                                        <strong>Code Postal</strong> :
                                                                        ";
                                            echo $row['cp'] . "</div>";
                                            echo "<div class=\"row\">
                                                                        <strong>Ville</strong> :
                                                                        ";
                                            echo $row['ville'] . "</div></div>";
                                        }
                                        else {
                                            echo "Aucun client trouvé.";
                                        }
                                    }
                                     else {
                                        echo 'Aucune info disponible sur le client';
                                     }
                                     ?>
                                </div>
                                
                                
                                <div class="group col-md-12" id="txtMach">
                                    <?php 
                                    if(isset($_GET['m'])) {
                                        $m = ($_GET['m']);

                                        $sql="SELECT * FROM machines WHERE code = '".$m."'";
                                        $result = $con->query($sql);
                                        $row = $result->fetch();
                                        if($row['code'] == $m) {
                                            echo "<div class=\"container\"><div class=\"row\">
						                <strong>Machine</strong> :
						                ";
                                            echo $row['marque'] . " " . $row['label'] . " " . $row['couleur'] . "</div></div>";              
                                        }
                                        else {
                                            echo "Aucune machine trouvé.";
                                        }
                                    }
                                    else {
                                        echo 'Aucune info disponible sur la machine...';
                                    }
                                    ?>
                                </div>
                                
                            </div>
                        </div>
                            </div>
                        
                        
                        
                        </div>
                        </div>





                        <div class="form-group">
                            <label for="symptome">Symptome de la machine <span>*</span></label>
                            <textarea name="symptome" id="symptome" rows="3" cols="45" style="resize:none" required class="form-control"></textarea>
                        </div>


                        <div class="col-sm">

                            <!-- <h4>Informations complémentaires</h4>-->
                            <div class="form-group">
                                <label for="batterie">Batterie</label>
                                <div class="btn-group btn-group-toggle mx-2" data-toggle="buttons">
                                    <label class="btn btn-danger">
                                        <input type="radio" name="batterie" id="oui" value="oui" autocomplete="off"> Oui
                                    </label>
                                    <label class="btn btn-danger">
                                        <input type="radio" name="batterie" id="non" value="non" autocomplete="off"> Non
                                    </label>
                                    <label class="btn btn-danger">
                                        <input type="radio" name="batterie" id="inc" value="inc" autocomplete="off"> Incorporée
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="chargeur">Chargeur</label>
                                <div class="btn-group btn-group-toggle mx-2" data-toggle="buttons">
                                    <label class="btn btn-danger">
                                        <input type="radio" name="chargeur" id="oui" value="oui" autocomplete="off"> Oui
                                    </label>
                                    <label class="btn btn-danger">
                                        <input type="radio" name="chargeur" id="non" value="non" autocomplete="off"> Non
                                    </label>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-10">
                                    <label for="acc">Accessoires</label>
                                    <textarea disabled name="acc" id="acc" rows="2" cols="30" style="resize:none" class="form-control"></textarea>
                                </div>
                                <div class="form-group col-md-2 my-4">
                                    <div class="custom-control custom-checkbox mr-sm-2">
                                        <input checked type="checkbox" class="custom-control-input" name="accNULL" id="accNULL" onclick="disabler('acc')">
                                        <label class="custom-control-label" for="accNULL">Aucun</label>
                                    </div>
                                </div>
                            </div>
                            <!--<h4>Information vendeur</h4>-->
                            <div class="form-group">
                                <label for="codvend">Vendeur<span>*</span></label>
                                <select name="codvend" id="codvend" class="custom-select" required>
                                    <option disabled value="" selected hidden>NOM Prénom</option>
                                    <?php

                                       $reponse = $con->query('SELECT * FROM vendeurs');


                                       //                                        foreach($response as $R) {
                                       //                                             echo "<option value=".$donnees['code']."> ".
                                       //                                                    $donnees['nom']." " donnees['prenom']."</option>";  
                                       //                                        }
                                       //                                   
                                       while ($donnees = $reponse->fetch())
                                       {
                                    ?>
                                    <option value=<?php echo $donnees['code']?>>
                                        <?php echo $donnees['nom']; echo " "; echo $donnees['prenom']; ?></option>
                                    <?php 			
                                       }

                                       $reponse->closeCursor(); 
                                    ?>
                                </select>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-lg-3 mx-auto">
                    <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Valider</button>
                </div>
            </form>
            <div id="recapCli">

            </div>
        </div>

        <!--
--  ZONE MODAL 
--
-->


        <!-- MODAL ------------------------------------------------------------------------->
        <div class="container">
            <div class="modal fade" id="myModal" role="dialog">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

                    <!-- CONTENU MODAL NOUVEAU CLIENT--------------------------------------------------->

                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Nouveau client</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div class="row">
                                <fieldset class="col-sm ">
                                    <h5>Coordonnées du client</h5>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="nom">Nom<span>*</span></label>
                                            <input type="text" name="nom" id="nom" class="form-control " placeholder="Nom" required autofocus />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="prenom">Prénom<span>*</span></label>
                                            <input type="text" name="prenom" id="prenom" class="form-control " placeholder="Prénom" required />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tel">Téléphone<span>*</span></label>
                                        <input type="text" name="tel" id="tel" class="form-control" placeholder="0692123456" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="adresse">Adresse<span>*</span></label>
                                        <input type="text" name="adresse" id="adresse" class="form-control" placeholder="123 rue Juliette-Dodu" required />
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="cp">Code Postal<span>*</span></label>
                                            <input type="text" name="cp" id="cp" class="form-control" placeholder="97400" required />
                                        </div>
                                        <div class="form-group col-md-7">
                                            <label for="ville">Ville<span>*</span></label>
                                            <input type="text" name="ville" id="ville" class="form-control" placeholder="Saint-Denis" required />
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset class="col-sm">
                                    <h5>Informations complémentaires</h5>
                                    <div class="form-group">
                                        <label for="email">E-mail</label>
                                        <input type="text" name="email" id="email" class="form-control" placeholder="email@email.com" />
                                    </div>
                                    <div class="form-group">
                                        <label for="numcli">Code Client</label>
                                        <input type="text" name="numcli" id="numcli" class="form-control" placeholder="3040" />
                                    </div>
                                    <div class="form-group">
                                        <label for="remise">Remise</label>
                                        <input type="text" name="remise" id="remise" class="form-control" placeholder="0692123456" />
                                    </div>
                                </fieldset>
                            </div>


                        </div>
                        <div class="modal-footer ">
                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 col-lg-3 mx-auto" type="submit">Valider</button>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!---------------FIN MODAL CLIENT--------------------->


        <!-- MODAL --------------------------------------------------------------------------->
        <div class="modal fade" id="myModal1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

                <!-- CONTENU MODAL NOUVELLE MACHINE--------------------------------------------------->

                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Nouvelle Machine</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row">
                            <fieldset class="col-sm border border-dark rounded">
                                <div class="col-lg-11 mx-auto">
                                    <h5>Informations machine</h5>

                                    <div class="form-group">
                                        <label for="label">Libellé machine</label>
                                        <input type="text" name="label" id="label" class="form-control" required autofocus />
                                    </div>
                                    <div class="form-group">
                                        <label for="marque">Marque</label>
                                        <input type="text" name="marque" id="marque" class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="couleur">Couleur</label>
                                        <input type="text" name="couleur" id="couleur" class="form-control" required />
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                    <div class="modal-footer ">
                        <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 col-lg-3 mx-auto" type="submit">Valider</button>
                    </div>
                </div>
            </div>
        </div>
        <!--------------FIN MODAL MACHINE--------------->

    </body>

</html>
