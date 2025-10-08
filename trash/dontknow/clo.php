<!DOCTYPE html>

<?php $menustatus = 7; ?>
<html>
<?php require ('./view/header.php');?> <!-- genere header -->

	<body>
		<?php include("menu.php"); ?> 


		<div class="page-section container-fluid col-lg-11 mx-auto my-5">
			<h3>Liste des clotures</h3>
			<?php 
				require_once('./config/conx.php');

    			$bdd = conx_bdd();
    			
				$result = $bdd->query('SELECT * FROM bdsav WHERE etat = "cloturé"')
                    
                    
			?>
			<table id="actu" class="table tabledata">
				<thead class="thead-light">
					<tr>
						<th scope="col">Numéro de fiche</th>
						<th scope="col">Etat</th>
						<th scope="col">Client</th>
						<th scope="col">Machine</th>
						<th scope="col">Options</th>
					</tr>
				</thead>
				<?php
				while ($donnees = $result->fetch())
				{
					$telcli = $donnees['telcli'];
					$codmach = $donnees['codmach'];
					$idClient = $donnees['numcli'];
					$client = $bdd->query("SELECT * FROM clients WHERE numcli = '$idClient'");
					$mach = $bdd->query("SELECT * FROM machines WHERE code = '$codmach'");
					$rowcli = $client->fetch();
		            $rowmach = $mach->fetch();
				?>
				    <tr class="<?php echo $donnees['etat'] == 'cloturé' ? 'blue' : 'gray'; ?>">
				    	<th scope="row"><?php echo $donnees['num'] . " "; ?>
				    	
				    	
					    <!--	<span class="badge badge-danger">
					    		<?php 
             //       var_dump((strtotime(date('Y-m-d G:i:s')) - strtotime($donnees['daterecup']))/ 86400 );
									 echo $donnees['etat'] == 'pret' ? 'Prêt' : ((int)((strtotime(date('Y-m-d G:i:s')) - strtotime($donnees['daterecup'])) / 86400) > 0  ? (int)((strtotime(date('Y-m-d G:i:s')) -
									  strtotime($donnees['daterecup'])) / 86400) > 1 ? (int)((strtotime(date('Y-m-d G:i:s')) - strtotime($donnees['daterecup'])) / 86400) . ' jours' : 'Hier' : 'Aujourd\'hui') ; 
					    		?> 
					    	</span> -->
					    	
					    	
				    	</th>
				    	<td><?php echo $donnees['etat']  ?></td>

					    <td><?php echo $rowcli['nom'] . " " . $rowcli['prenom']; ?></td>
					    <td><?php echo $rowmach['marque'] ." ". $rowmach['label'] ." ". $rowmach['couleur']; ?></td>
					    <td>
							<button type="button" class="btn btn-outline-danger1 btn-rounded btn-block" data-toggle="modal" data-target="#modal<?php echo $donnees['num']; ?>" >
								Afficher
							</button>
					    </td>
				   	</tr>
				   	<div class="modal fade" id="modal<?php echo $donnees['num']; ?>" tabindex="-1" role="dialog" aria-labelledby="modal<?php echo $donnees['num']; ?>Label" aria-hidden="true">
						<div class="modal-dialog modal-dialog-centered" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title" id="exampleModalLabel"><?php echo $rowcli['nom'] . " " . $rowcli['prenom'] . " - " . $rowmach['marque'] ." ". $rowmach['label'] ." ". $rowmach['couleur']; ?></h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body">
									<?php 
										echo "<div class=\"container\"><div class=\"row\">
						                <strong>Date de récupération</strong> :
						                ";
						                echo date('d/m/Y H:i', strtotime($donnees['daterecup'])) . "</div>" ;
						                echo "<div class=\"row\">
						                <strong>Client</strong> :
						                ";
						                echo $rowcli['nom'] . " " . $rowcli['prenom'] ."</div>";
						                echo "<div class=\"row\">
						                <strong>Numéro de téléphone</strong> :
						                ";
						                echo $rowcli['tel'] . "</div>"; 
						                echo "<div class=\"row\">
						                <strong>Machine</strong> :
						                ";
						                echo $rowmach['marque'] ." ". $rowmach['label'] ." ". $rowmach['couleur'] . "</div>";
						                echo "<div class=\"row\">
						                <strong>Mot de Passe </strong> :
						                ";
						                echo $donnees['mdpwindows'] . "</div>";
						                echo "<div class=\"row\">
						                <strong>Symptome</strong> :
						                ";
						                echo $donnees['sympt'] . "</div></div>";
									?>
								</div>
								<div class="modal-footer">
                                    
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
									<a role="button" class="btn btn-primary" target="_blank" href="fpdf/pecpdf.php?q=<?php echo $donnees['num'] ?>">Fiche PEC</a>

                                        <a role="button" class="btn btn-primary" target="_blank" href="fpdf/clopdf.php?q=<?php echo $donnees['num'] ?>">Fiche Clôture</a>

								</div>
							</div>
						</div>
					</div>
				<?php
				}
				$result->closeCursor();
				?>
			</table>
    	</div>
	</body>
</html>