<?php
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	if(!empty($_GET['id'])){
		$idBdsav = $_GET['id'];
		$sql="SELECT * FROM bdsav WHERE num = '$idBdsav'";
		$smt = $bdd->query($sql);
		$donnees = $smt->fetch();
		$reqClient = $bdd->query('SELECT * FROM clients WHERE numcli =' . $donnees['numcli']);
		$rowcli = $reqClient->fetch();
		$reqMach = $bdd->query('SELECT * FROM machines WHERE code ='.$donnees['codmach']);
		$rowmach = $reqMach->fetch();
		echo '
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel"> '. $rowcli['nom'] . " " . $rowcli['prenom'] . " - " . $rowmach['marque'] ." ". $rowmach['label'] ." ". $rowmach['couleur'] . '</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				 <div class="container"><div class="row">
	                <strong>Date de récupération</strong> :'.date('d/m/Y', strtotime($donnees['daterecup'])) . "</div>" ;
	                echo "<div class=\"row\"><strong>Date de restitution </strong> :";
	                echo date('d/m/Y', strtotime($donnees['dateRestitution'])) . "</div>";
	                echo "<div class=\"row\"><strong>Client</strong> :";
	                echo $rowcli['nom'] . " " . $rowcli['prenom'] ."</div>";
	                echo "<div class=\"row\"><strong>Numéro de téléphone</strong> :";
	                echo $rowcli['tel'] . "</div>"; 
	                echo "<div class=\"row\"><strong>Machine</strong> :";
	                echo $rowmach['marque'] ." ". $rowmach['label'] ." ". $rowmach['couleur'] . "</div>";
	                echo "<div class=\"row\"><strong>Mot de Passe </strong> :";
	                echo $donnees['mdpwindows'] . "</div>"; 
	                echo "<div class=\"row\"><strong>Symptome</strong> :";
	                echo $donnees['sympt'] . '</div></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
				<a role="button" class="btn btn-primary" target="_blank" href="fpdf/newTemplatePec.php?q='. $donnees['num'] .'">Fiche PEC</a>

                    <a role="button" class="btn btn-primary" target="_blank" href="fpdf/newTemplateFacturation.php?q='. $donnees['num'] .'">Fiche Restitution</a>

                
            </div>
		</div>';
	}

		?>