<!DOCTYPE html>
<!--
Script "Liste des machines"
-->

<?php $menustatus = 4; ?>
<html>
	<?php
        require ('./view/header.php');
     //    require_once('./config/conx.php');

    	// $bdd = conx_bdd();
            
        if (isset ($_POST['action']) ) {
                
            switch ($_POST['action']) {
                case 'addmach': 
                    if (!empty($_POST['label']) && !empty($_POST['marque']) && !empty($_POST['couleur'])) {

                        $rs = add_mach( $_POST['label'], $_POST['marque'], $_POST['couleur'] );



    //				    $label = $_POST['label'];
    //                    $marque = $_POST['marque'];
    //                    $couleur = $_POST['couleur'];
    //                    $num = $bdd->query("SELECT COUNT(*) FROM machines");
    //                    $num2 = $num->fetch();
    //                    $code = $beginning + $num2[0] ;

    //				$bdd->query("INSERT INTO machines (code, label, marque, couleur) VALUES ('$code', '$label', '$marque', '$couleur')");


                        if ($rs != false){
                            //pas d'erreur
                            $msg =  '<div class="alert alert-success alert-dismissible">
                                    <div class="close" data-dismiss="alert" aria-label="close">&times;</div>
                                    <strong>Ajout réussi !</strong> La machine a bien été ajouté au registre.
                                    </div>';

                        } 
                        else { 
                            //erreur
                            $msg = '<div class="alert alert-danger alert-dismissible">
                                    <div class="close" data-dismiss="alert" aria-label="close">&times;</div>
                                    <strong>Erreur !</strong> La machine n\'a pas été ajouté, vérifier le formulaire.
                                    </div>'; 
                        } 
                    }
                    break ; 
                default  : 
                $msg = '<div class="alert alert-danger alert-dismissible">
                        <div class="close" data-dismiss="alert" aria-label="close">&times;</div>
                        <strong>Erreur !</strong> Aucune action spécifiée
                        </div>';
            }
        }
            
    ?>
		
	<body>
		<?php 
            include("menu.php"); 
        ?>

		<div class="page-section container-fluid col-lg-5 mx-auto my-5" id="ordi_form">
		 
			<h3 class="mx-auto">Nouvelle machine</h3>
			<div class="">
				<form method="post">
				    <input type='hidden'  name='action' value='addmach' />
				    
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
						<button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Valider</button>
					</div>
					<?php     
                        if (isset($msg)) echo $msg; 
                    ?>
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
						<th scope="col">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php

					$reponse = $bdd->query('SELECT * FROM machines');
					while ($donnees = $reponse->fetch()) {
					?>
					    <tr>
					    	<th scope="row"><?php echo $donnees['code']; ?></th>
						    <td><?php echo $donnees['label']; ?></td>
						    <td><?php echo $donnees['marque']; ?></td>
						    <td><?php echo $donnees['couleur']; ?></td>
						    <td>
						        <a role="button" class="btn btn-outline-danger btn-rounded btn-block" href="prise.php?m=<?php echo $donnees['code'] ?>" >
								  	PEC
								</a>
							</td>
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