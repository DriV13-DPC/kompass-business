<!DOCTYPE html>
<!--
Script "Liste des vendeurs"
-->

<?php $menustatus = 5; ?>
<html>
<?php
//    $error = false; 
//    $typeerror = false;
//    $msg = false;
    //echo $_POST['nom'];
    require ('./view/header.php');
    
//       if (isset ($_POST['action']) ){
//         
//        switch ($_POST['action']) {
//            case 'addvendeur': 
//				if (!empty($_POST['nom']) && !empty($_POST['prenom'])
//					) {
//                   // si code postal existe
//                    if (isset( $_POST['cp'] ) ){
//                        if(is_numeric( $_POST['cp'])){
//                            //le code postal est numéric format OK 
//                            $cp =  $_POST['cp'];
//                        }else{
//                            //CP mauvais format 
//                            $error = true;
//                            $typeerror = 'Mauvais format de code postal';
//                        }
//                    }else{
//                        $error = true ; 
//                        //code postal non défini
//                        // erreur 
//                        $typeerror = "Code postal non défnie";
//                    }
//                    
//                    if (!$error) {
//                    
//                        $rs = add_vendeur($_POST['nom'], $_POST['prenom'], 
//						isset( $_POST['adresse'] ) ?   $_POST['adresse'] : null ,
//						isset( $_POST['cp'] )      ?   $_POST['cp'] : null,
//                       // $cp ,
//                        isset( $_POST['ville'] )   ?   $_POST['ville'] : null ,
//                        isset($_POST['tel1'])      ?   $_POST['tel1'] : null ,
//                        isset( $_POST['tel2'] )    ?   $_POST['tel2'] : null );
//
//                        if ($rs != false){
//                                //pas d'erreur
//                                $msg =  '<div class="alert alert-success alert-dismissible">
//                                        <div class="close" data-dismiss="alert" aria-label="close">&times;</div>
//                                        <strong>Ajout réussi !</strong> Le vendeur a bien été ajouté au registre.
//                                        </div>';
//                        } 
//                        else { 
//                            $error = true ; 
//                            $typeerror = "Erreur de la base de donnée";
//                        }
//                    }
//                    
//                    if($error){
//                        //Il y a au moins une erreur 
//                        //erreur
//                        $msg = '<div class="alert alert-danger alert-dismissible">
//                                <div class="close" data-dismiss="alert" aria-label="close">&times;</div>
//                                <strong>Erreur !</strong> Le vendeur n\'a pas été ajouté, vérifier le formulaire. : ';
//
//                        if ($typeerror){
//                            $msg .= '
//                                <ul>
//                                <li>'.$typeerror.'</li>
//                                </ul>';
//                        }
//                        
//                        $msg .='</div>'; 
//                        
//                    }
//                }
//                break ;
//        }
//    }
?>
	
	<body>
		<?php include("menu.php"); ?>
	
		<?php
			require_once('./config/conx.php');

    		$bdd = conx_bdd();

			if (!empty($_POST['nom']) && !empty($_POST['prenom'])) 
			{
				$nom = $_POST['nom'];
				$prenom = $_POST['prenom'];
				$mail_vendeur = $_POST['mail_vendeur'];
				if (!empty($_POST['tel1'])) 
				{
					$tel1 = $_POST['tel1'];
				}
				else
				{
					$tel1 = NULL;
				}
				if (!empty($_POST['tel2'])) 
				{
					$tel2 = $_POST['tel2'];
				}
				else
				{
					$tel2 = NULL;
				}
				if (!empty($_POST['adresse'])) 
				{
					$adresse = $_POST['adresse'];
				}
				else
				{
					$adresse = "";
				}
				if(!empty($_POST['cp']))
				{
					$cp = (int)$_POST['cp'];
				}
				else
				{
					$cp = 0;
				}
				if(!empty($_POST['ville']))
				{
					$ville = $_POST['ville'];
				}
				else
				{
					$ville = "";
				}

//				$num = $bdd->query("SELECT COUNT(*) FROM vendeurs");
//				$num2 = $num->fetch();
//				$code = $beginning + $num2[0] ;
//
				$bdd->query("INSERT INTO vendeurs (nom, prenom, adresse,mail_vendeur, cp, ville, tel1, tel2) VALUES ('$nom', '$prenom', '$adresse','$mail_vendeur', '$cp', '$ville', '$tel1', '$tel2')");
		?>


		<div class="page-section container-fluid col-lg-6 mx-auto my-5">

				<div class="alert alert-success alert-dismissible">
					<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
					<strong>Ajout réussi !</strong> Le vendeur a bien été ajouté au registre.
				</div>
		<?php
			}
			else
			{
		?>
				<div class="alert alert-danger alert-dismissible">
					<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
					<strong>Erreur !</strong> Le vendeur n'a pas été ajouté, vérifier le formulaire.
				</div>
		<?php
			}
		?>
		</div>

		<div class="page-section container-fluid col-lg-6 mx-auto my-5" id="vendeur_form">
			<h3 class="mx-auto">Nouveau Vendeur</h3>
			<!--<?= $msg ?>-->
			<form method="post">
			<!--   <input type='hidden'  name='action' value='addvendeur' />     -->
				<div class="row">
					<fieldset class="col-sm border border-dark rounded">
						<h5>Informations vendeur</h5>
						<div class="mx-auto my-4">
							<div class="form-group">
								<label for="nom">Nom<span>*</span></label>
								<input type="text" name="nom" id="nom" class="form-control" placeholder="Nom" required autofocus />
							</div>
							<div class="form-group">
								<label for="prenom">Prénom<span>*</span></label>
								<input type="text" name="prenom" id="prenom" class="form-control" placeholder="Prénom" required  />
							</div>
							<div class="form-group">
								<label for="mail_vendeur">E-mail<span>*</span></label>
								<input type="mail" name="mail_vendeur" id="mail_vendeur" class="form-control" placeholder="E-mail" required  />
							</div>
						</div>
					
						<h5>Informations complémentaires</h5>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="tel1">Téléphone 1 </label>
								<input type="text" name="tel1" id="tel1" class="form-control" placeholder="0692123456"/>
							</div>
							<div class="form-group col-md-6">
								<label for="tel2">Téléphone 2 </label>
								<input type="text" name="tel2" id="tel2" class="form-control" placeholder="0262123456" />
							</div>
						</div>
						<div class="form-group">
							<label for="adresse">Adresse</label>
							<input type="text" name="adresse" id="adresse" class="form-control" placeholder="123 rue Juliette-Dodu" />
						</div>
						<div class="form-row">
							<div class="form-group col-md-3">
								<label for="cp">Code Postal : </label>
								<input type="text" maxlength="5" name="cp" id="cp" class="form-control" placeholder="97400"/>
							</div>    
							<div class="form-group col-md-5">
								<label for="ville">Ville : </label>
								<input type="text" name="ville" id="ville" class="form-control" placeholder="Saint-Denis" />
							</div>
						</div>
					</fieldset>
				</div>
				<div class="col-lg-3 mx-auto">
					<button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Valider</button>
				</div>
			</form>
		</div>

		<div class="page-section container-fluid col-lg-11 mx-auto" id="vendeur_list">
			<h3>Liste des vendeurs</h3>
			<table id="vend" class="table tabledata">
				<thead class="thead-light">
					<tr>
						<th scope="col">Code</th>
						<th scope="col">Nom</th>
						<th scope="col">Prenom</th>
						<th scope="col">E-mail</th>
						<th scope="col">Adresse</th>
						<th scope="col">Code Postal</th>
						<th scope="col">Ville</th>
						<th scope="col">Téléphone 1</th>
						<th scope="col">Téléphone 2</th>
					</tr>
				</thead>
				<?php

				$reponse = $bdd->query('SELECT * FROM vendeurs');
				while ($donnees = $reponse->fetch()) {
				?>
				    <tr>
				    	<th scope="row"><?php echo $donnees['code']; ?></th>
					    <td><?php echo htmlentities($donnees['nom']);  ?></td>
					    <td><?php echo htmlentities($donnees['prenom']); ?></td>
						<td><?php echo htmlentities($donnees['mail_vendeur']); ?></td>
					    <td><?php echo $donnees['adresse']; ?></td>
					    <td><?php echo $donnees['cp']; ?></td>
					    <td><?php echo $donnees['ville']; ?></td>
					    <td><?php echo $donnees['tel1']; ?></td>
					    <td><?php echo $donnees['tel2']; ?></td>
				   	</tr>
				<?php
				}

				$reponse->closeCursor();
				?>
			</table>
		</div>
	</body>
</html>