<!DOCTYPE html>
<!--
Script "Ajout de machine"
-->

<?php $menustatus = 4; ?>
<?php $beginning = 2715; 

require_once('./../config/conx.php');

$bdd = conx_bdd();
?>
<html>
<?php require('./view/header.php') ?>

<body>
    <?php include('menu.php'); ?>

    <div class="page-section container-fluid col-lg-5 mx-auto my-5" id="ordi_form">
        <?php
			if (!empty($_POST['label']) && !empty($_POST['marque']) && !empty($_POST['couleur'])) 
			{
				$label = $_POST['label'];
				$marque = $_POST['marque'];
				$couleur = $_POST['couleur'];
				$num = $bdd->query("SELECT COUNT(*) FROM machines");
				$num2 = $num->fetch();
				$code = $beginning + $num2[0] ;

				$bdd->query("INSERT INTO machines (code, label, marque, couleur) VALUES ('$code', '$label', '$marque', '$couleur')");
		?>
        <div class="alert alert-success alert-dismissible">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            <strong>Ajout réussi !</strong> La machine a bien été ajouté au registre.
        </div>
        <?php
			}
			else
			{
		?>
        <div class="alert alert-danger alert-dismissible">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            <strong>Erreur !</strong> La machine n'a pas été ajouté, vérifier le formulaire.
        </div>
        <?php
			}
		?>
        <h3 class="mx-auto">Nouvelle machine</h3>
        <div class="">
            <form method="post" action="newordi.php">
                <div class="form-row">
                    <fieldset class="col-sm border border-dark rounded">
                        <div class="col-lg-11 mx-auto">
                            <h5>Informations machine</h5>
                            <div class="form-group">
                                <label for="label">Libellé machine<span>*</span></label>
                                <input type="text" name="label" id="label" class="form-control" required autofocus />
                            </div>
                            <div class="form-group">
                                <label for="marque">Marque<span>*</span></label>
                                <input type="text" name="marque" id="marque" class="form-control" required />
                            </div>
                            <div class="form-group">
                                <label for="couleur">Couleur<span>*</span></label>
                                <input type="text" name="couleur" id="couleur" class="form-control" required />
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-lg-3 mx-auto">
                    <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Validez</button>
                </div>
            </form>
        </div>
    </div>

    <div class="page-section container-fluid col-lg-11 mx-auto" id="ordi_list">
        <h3>Liste des machines</h3>
        <table id="ordi" class="table tabledata">
            <thead class="thead-light">
                <tr>
                    <th scope="col">Code</th>
                    <th scope="col">Libellé Machine</th>
                    <th scope="col">Marque</th>
                    <th scope="col">Couleur</th>
                </tr>
            </thead>
            <tbody>
                <?php

					$reponse = $bdd->query('SELECT * FROM machines');

					while ($donnees = $reponse->fetch())
					{
					?>
                <tr>
                    <th scope="row"><?php echo $donnees['code']; ?></th>
                    <td><?php echo $donnees['label']; ?></td>
                    <td><?php echo $donnees['marque']; ?></td>
                    <td><?php echo $donnees['couleur']; ?></td>
                </tr>
                <?php
					}

					$reponse->closeCursor();
					?>
            </tbody>
        </table>
    </div>
</body>

</html>
