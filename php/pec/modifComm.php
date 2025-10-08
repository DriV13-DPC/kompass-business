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

		echo '<form id="symptomeForm" method=\'post\' action="index.php" > 
             	<div class="modal-header"><h5 class="modal-title" id="modalChangeCommentTitle">' . $donnees['num'] .' : ' .   $rowcli['nom'] .' '. $rowcli['prenom'] .' </h5>
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                  <span aria-hidden="true">&times;</span>
	                </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="' . $donnees['num'] . '" />
                    <input hidden name="newSympt" value="" />
	                <label for="comment">Commentaire Technicien:</label>
	                <textarea name="newCommentTech"  class="form-control" rows="5" id="comment">' .trim($donnees['avisvend']) .'</textarea>
                </div>
                <div class="modal-footer">        
               		<button type="submit" class="btn btn-primary"  >Modifier</button>
              	</div>
			 </form>';
	}

		?>