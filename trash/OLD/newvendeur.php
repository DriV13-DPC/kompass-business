<!DOCTYPE html>
<!--
Script "Envoi fiche vendeur"
-->

<?php $menustatus = 5; ?>
<?php $beginning = 100; 

require_once('./../config/conx.php');

$bdd = conx_bdd();
?>
<html>
	<head>
		<meta name="author" content="Hugo MOREAU" />
    	<meta name=viewport content="width=device-width, initial-scale=1">		
		<title>DEPANN PC - VENDEUR</title>
		<link rel="stylesheet" href="css/own.css" />
		<script src="js/jquery.js"></script>
		<link rel="stylesheet" href="css/bootstrap.min.css" />
		<script type="text/javascript" src="js/bootstrap.min.js"></script>
		<script type="text/javascript" src="js/script.js"></script>
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css">		
		<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" ></script>
		<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js" ></script>
		<script type="text/javascript">
			$(document).ready(function() {
		    	$('#vend').DataTable();
			} );
		</script>
	</head>
	<body>
		<?php include('menu.php') ?>
		<div class="page-section container-fluid col-lg-10 mx-auto my-5" id="vendeur_form">
		<?php
			if (!empty($_POST['nom']) && !empty($_POST['prenom'])) 
			{
				$nom = $_POST['nom'];
				$prenom = $_POST['prenom'];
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

				$num = $bdd->query("SELECT COUNT(*) FROM vendeurs");
				$num2 = $num->fetch();
				$code = $beginning + $num2[0] ;

				$bdd->query("INSERT INTO vendeurs (code, nom, prenom, adresse, cp, ville, tel1, tel2) VALUES ('$code', '$nom', '$prenom', '$adresse', '$cp', '$ville', '$tel1', '$tel2')");
		?>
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
			<h3 class="mx-auto">Nouveau Vendeur</h3>
			<form method="post" action="newvendeur.php">
				<div class="row">
					<fieldset class="col-sm border border-dark rounded">
						<h5>Informations vendeur</h5>
						<style>
							.form-control:focus{border-color: #E3000F;  box-shadow: 1px 1px 1px 1px red; -webkit-box-shadow: 0px 0px 5px 1px red;} 
							.has-error .form-control:focus{box-shadow: none; -webkit-box-shadow: none;}
						</style>
						<div class="mx-auto my-4">
							<div class="form-group">
								<label for="nom">Nom</label>
								<input type="text" name="nom" id="nom" class="form-control" placeholder="HADJEE" required autofocus />
							</div>
							<div class="form-group">
								<label for="prenom">Prenom </label>
								<input type="text" name="prenom" id="prenom" class="form-control" placeholder="Habib" required />
							</div>
						</div>
					</fieldset>
					<fieldset class="col-sm">
						<h5>Informations complémentaires</h5>
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="tel1" class=>Téléphone 1 </label>
								<input type="text" name="tel1" id="tel1" class="form-control" />
							</div>
							<div class="form-group col-md-6">
								<label for="tel2">Téléphone 2 </label>
								<input type="text" name="tel2" id="tel2" class="form-control" />
							</div>
						</div>
						<div class="form-group">
							<label for="adresse">Adresse</label>
							<input type="text" name="adresse" id="adresse" class="form-control" />
						</div>
						<div class="form-row">
							<div class="form-group col-md-3">
								<label for="cp">Code Postal : </label>
								<input type="text" name="cp" id="cp" class="form-control" />
							</div>
							<div class="form-group col-md-5">
								<label for="ville">Ville : </label>
								<input type="text" name="ville" id="ville" class="form-control" />
							</div>
						</div>
					</fieldset>
				</div>
				<style type="text/css">
					.btn-outline-danger{border-color: #E3000F;}
					.btn-outline-danger:hover{background-color: #E3000F;}
				</style>
				<div class="col-lg-3 mx-auto">
					<button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Validez</button>
				</div>
			</form>
		</div>

		<div class="page-section container-fluid col-lg-11 mx-auto" id="vendeur_list">
			<h3>Liste des vendeurs</h3>
			<table id="vend" class="table">
				<thead class="thead-light">
					<tr>
						<th scope="col">Code</th>
						<th scope="col">Nom</th>
						<th scope="col">Prenom</th>
						<th scope="col">Adresse</th>
						<th scope="col">Code Postal</th>
						<th scope="col">Ville</th>
						<th scope="col">Téléphone 1</th>
						<th scope="col">Téléphone 2</th>
					</tr>
				</thead>
				<?php

				$reponse = $bdd->query('SELECT * FROM vendeurs');

				while ($donnees = $reponse->fetch())
				{
				?>
				    <tr>
				    	<th scope="row"><?php echo $donnees['code']; ?></th>
					    <td><?php echo $donnees['nom']; ?></td>
					    <td><?php echo $donnees['prenom']; ?></td>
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