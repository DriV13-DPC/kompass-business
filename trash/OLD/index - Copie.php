<!DOCTYPE html>
<!--
Script "Accueil du site de gestion"
@hugomor
Derniere modification : 17/07/2019
-->

<?php $menustatus = 0 ?>
<html>
    <head>
    	<meta name="author" content="Hugo MOREAU" />
    	<meta name=viewport content="width=device-width, initial-scale=1">
        <title>DEPANN PC - GESTION</title>
		<meta charset="utf-8" />
		<link rel="stylesheet" href="css/own.css" />
		<script src="js/jquery.js"></script>
		<link rel="stylesheet" href="css/bootstrap.min.css" />
		<link rel="stylesheet" type="text/css" href="css/font-awesome.css">
		<script type="text/javascript" src="js/bootstrap.min.js"></script>
		<script src="js/script.js"></script>
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css">		
		<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" ></script>
		<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js" ></script>
		<script type="text/javascript">
			$(document).ready(function() {
			    $('#actu').DataTable( {
			        "language": {
			            "lengthMenu": "Afficher _MENU_ fiches par page",
			            "zeroRecords": "Rien ne correspond aux données entrées.",
			            "info": "Affiche actuellement la page _PAGE_ sur _PAGES_",
			            "infoEmpty": "Aucune fiche actuellement.",
			            "infoFiltered": "(filtré depuis _MAX_ données totales)",
			            "oPaginate": {
					        "sFirst":      "Premier",
					        "sPrevious":   "Pr&eacute;c&eacute;dent",
					        "sNext":       "Suivant",
					        "sLast":       "Dernier" 
					    },
					    "sSearch":         "Rechercher&nbsp;:"
			        }
			    } );
			} );;
		</script>
    </head>
    
    <body>

		<?php include("menu.php"); ?>

		<style>
			.form-control:focus{border-color: #E3000F;  box-shadow: 1px 1px 1px 1px red; -webkit-box-shadow: 0px 0px 5px 1px red;} 
			.has-error .form-control:focus{box-shadow: none; -webkit-box-shadow: none;}
			.gray{background-color: gray;}
			.green{background-color: #228B22;}
			.red{background-color: #FF4C4C;}
		</style>
		<div class="page-section container-fluid col-lg-11 mx-auto my-5">
			<h3>Liste des machine pris en charges non restitués</h3>
			<?php 
				require_once('./../config/conx.php');

				$bdd = conx_bdd();

				$result = $bdd->query('SELECT * FROM bdsav WHERE etat = "PEC" OR etat = "pret"')

			?>
			<style type="text/css">
				.btn-outline-danger{border-color: #E3000F; background-color: white;}
				.btn-outline-danger:hover{background-color: #E3000F;}
			</style>
			<table id="actu" class="table">
				<thead class="thead-light">
					<tr>
						<th scope="col">Numéro de fiche</th>
						<th scope="col">Client</th>
						<th scope="col">Machine</th>
						<th scope="col">Mot de Passe</th>
						<th scope="col">Batterie</th>
						<th scope="col">Chargeur</th>
						<th scope="col">Symptome</th>
						<th scope="col">Options</th>
					</tr>
				</thead>
				<?php
				while ($donnees = $result->fetch())
				{
					$telcli = $donnees['telcli'];
					$codmach = $donnees['codmach'];
					$client = $bdd->query("SELECT * FROM clients WHERE tel = '$telcli'");
					$mach = $bdd->query("SELECT * FROM machines WHERE code = '$codmach'");
					$rowcli = $client->fetch();
		            $rowmach = $mach->fetch();
				?>
				    <tr class="<?php echo $donnees['etat'] == 'pret' ? 'green': (strtotime(date('Y-m-d G:i:s')) - strtotime($donnees['daterecup']) > 3 * 86400 ? (strtotime(date('Y-m-d G:i:s')) - strtotime($donnees['daterecup']) > 30 * 86400 ? 'red' : 'gray') : '') ?>">
				    	<th scope="row"><?php echo $donnees['num'] . " "; ?>
					    	<span class="badge badge-danger">
					    		<?php 
					    			echo $donnees['etat'] == 'pret' ? 'Prêt' : ((int)((strtotime(date('Y-m-d G:i:s')) - strtotime($donnees['daterecup'])) / 86400) > 0  ? (int)((strtotime(date('Y-m-d G:i:s')) - strtotime($donnees['daterecup'])) / 86400) > 1 ? (int)((strtotime(date('Y-m-d G:i:s')) - strtotime($donnees['daterecup'])) / 86400) . ' jours' : 'Hier' : 'Aujourd\'hui') ; 
					    		?>
					    	</span>
				    	</th>
					    <td><?php echo $rowcli['nom'] . " " . $rowcli['prenom']; ?></td>
					    <td><?php echo $rowmach['marque'] ." ". $rowmach['label'] ." ". $rowmach['couleur']; ?></td>
					    <td><?php echo $donnees['mdpwindows']; ?></td>
					    <td><?php echo $donnees['bat']; ?></td>
					    <td><?php echo $donnees['chargeur']; ?></td>
					    <td><?php echo $donnees['accessoire']; ?></td>
					    <td>
					    	<div class="row">
					    		<div class="col-xs-6 text-left">
							    	<a class="btn btn-outline-danger btn-rounded btn-block" role="button" href="<?php echo $donnees['etat'] == 'pret' ? 'newrestitution.php?numsav=' . $donnees['num'] : 'restitution.php?numsav=' . $donnees['num']; ?>">
										Rendre
									</a>
								</div>
								<div class="col-xs-6 text-right">
							    	<a role="button" class="btn btn-outline-danger btn-rounded btn-block" href="newrestitution.php?clo=true&numsav=<?php echo $donnees['num']; ?>" >
									  	Cloturer
									</a>
								</div>
							</div>
					    </td>
				   	</tr>
				<?php
				}
				$result->closeCursor();
				?>
			</table>
    		<center><p><?php echo date('d/m/Y'); echo strlen('Texte a imprimer imrtdjse'); ?></p></center>
    	</div>
    </body>
</html>