<!DOCTYPE html>
<!--
Script "Envoi fiche client"
@hugomor
Derniere modification : 11/07/2019
-->

<?php $menustatus = 3; ?>
<?php $beginning = 103; 

require_once('./../config/conx.php');

$bdd = conx_bdd();

?>
<html>

<?php require ('./view/header.php');?>
<!--genere header-->

<body>
    <?php include "menu.php"; ?>

    <div class="page-section container-fluid col-lg-10 mx-auto my-5" id="client_form">
        <?php 
            if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['tel']) && !empty($_POST['adresse']) && !empty($_POST['cp']) && !empty($_POST['ville']) ) 
			{
                $sth = $bdd->prepare("INSERT INTO clients (tel, nom, prenom, adresse, cp, ville, email,  remise) VALUES (
                    :tel,  :nom , :prenom , :adresse , :cp , :ville , :email , :rem )");
//                '$tel', '$nom', '$prenom', '$adresse', '$cp', '$ville', '$email',  '$remise' )");
                
                $rs = $sth->execute(array(':tel' => $_POST['tel'], 
                                    ':nom' => $_POST['nom'],
                                    ':prenom' => $_POST['prenom'],
                                    ':adresse' => $_POST['adresse'],
                                    ':cp' => $_POST['cp'],
                                    ':ville' => $_POST['ville'],
                                    ':email' => $_POST['email'],
                                    ':rem' => isset( $_POST['rem'] ) ?   $_POST['rem'] : null   
                                   ));
                                     
//                var_dump($rs);
//                var_dump($bdd->errorInfo());
                                     
//                if(is_null($_POST['rem']) ){
//                    $rem  = 'test';    
//                    
//                }else {
//                    $rem = $_POST['rem'];
//                }
//                
                
                
                
//                $mavar = is_null($mavar) ?    'test'  : $mavar
//                
//                $mavar = $mavar ?? 'test'
//                
//                
                if ($rs != false){
                    //pas d'erreur
                    echo '  <div class="alert alert-success alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Ajout réussi !</strong> Le client a bien été ajouté au registre.
                            </div>';

                }else{
                    //erreur
                    echo ' <div class="alert alert-danger alert-dismissible">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        <strong>Erreur !</strong> Le client n\'a pas été ajouté, vérifier le formulaire.
                    </div>';
                }
                    
            }
        
			?>
        <h3 class="mx-auto">Nouveau Client</h3>
        <form method="post" action="newclient.php">
            <div class="row">
                <fieldset class="col-sm border border-dark rounded">
                    <h5>Coordonnées du client</h5>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="nom">Nom</label>
                            <input type="text" name="nom" id="nom" class="form-control " placeholder="Nom" required autofocus />
                        </div>
                        <div class="form-group col-md-6">
                            <label for="prenom">Prénom</label>
                            <input type="text" name="prenom" id="prenom" class="form-control " placeholder="Prénom" required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tel">Téléphone</label>
                        <input type="text" name="tel" id="tel" class="form-control" placeholder="0692123456" required />
                    </div>
                    <div class="form-group">
                        <label for="adresse">Adresse</label>
                        <input type="text" name="adresse" id="adresse" class="form-control" placeholder="123 rue Juliette-Dodu" required />
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="cp">Code Postal</label>
                            <input type="text" name="cp" id="cp" class="form-control" placeholder="97400" required />
                        </div>
                        <div class="form-group col-md-5">
                            <label for="ville">Ville</label>
                            <input type="text" name="ville" id="ville" class="form-control" placeholder="Saint-Denis" required />
                        </div>
                    </div>
                </fieldset>
                <fieldset class="col-sm ">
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
            <div class="col-lg-3 mx-auto">
                <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Validez</button>
            </div>
        </form>
    </div>

    <div class="page-section container-fluid col-lg-11 mx-auto" id="client_list">
        <h3>Liste des clients</h3>
        <table id="actu" class="table tabledata">
            <thead class="thead-light">
                <tr>
                    <th scope="col">Code client</th>
                    <th scope="col">Numéro</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Prénom</th>
                    <th scope="col">Adresse</th>
                    <th scope="col">Code Postal</th>
                    <th scope="col">Ville</th>
                    <th scope="col">Email</th>
                    <th scope="col">Remise</th>
                </tr>
            </thead>
            
            <?php

				$reponse = $bdd->query('SELECT * FROM clients');

				while ($donnees = $reponse->fetch())
				{
				?>
            <tr>
                <th scope="row"><?php echo $donnees['numcli']; ?></th>
                <td><?php echo $donnees['tel']; ?></td>
                <td><?php echo $donnees['nom']; ?></td>
                <td><?php echo $donnees['prenom']; ?></td>
                <td><?php echo $donnees['adresse']; ?></td>
                <td><?php echo $donnees['cp']; ?></td>
                <td><?php echo $donnees['ville']; ?></td>
                <td><?php echo $donnees['email']; ?></td>
                <td><?php echo $donnees['remise']; ?></td>
            </tr>
            <?php
				}

				$reponse->closeCursor();
				?>
        </table>
    </div>
</body>

</html>
