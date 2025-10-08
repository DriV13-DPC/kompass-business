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
		echo '<form>
				<div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Etes-vous sûr de vouloir cloturer le client '. $rowcli['nom'] . ' ' . $rowcli['prenom'].' ?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Non</button>
                    <a role="button" class="btn btn-secondary" href="newrestitution.php?clo=true&numsav= ' . $donnees['num'] . ' " >
                        Oui
                    </a>
                </div>
             </form>';
	}

		?>