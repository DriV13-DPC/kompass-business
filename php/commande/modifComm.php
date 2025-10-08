<?php
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	if(!empty($_GET['id'])){
		$idCommande = $_GET['id'];
		$sql="SELECT * FROM commande WHERE id = '$idCommande'";
		$smt = $bdd->query($sql);
		$donnees = $smt->fetch();
		$reqClient = $bdd->query('SELECT * FROM clients WHERE numcli =' . $donnees['clientID']);
		$rowcli = $reqClient->fetch();

		echo '<form id="commentaireForm" method=\'post\' > 
             	<div class="modal-header"><h5 class="modal-title" id="modalChangeCommentTitle">' . $donnees['id'] .' : ' .   $rowcli['nom'] .' '. $rowcli['prenom'] .' </h5>
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                  <span aria-hidden="true">&times;</span>
	                </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="' . $donnees['id'] . '" />
                    <input type="hidden" name="action" value="modifCommentaire" />
	                <label for="comment">Commentaire :</label>
	                <textarea name="newComment"  class="form-control" rows="5" id="comment">' .trim($donnees['commentaire']) .'</textarea>
                </div>
                <div class="modal-footer">        
               		<button type="submit" class="btn btn-primary"  >Modifier</button>
              	</div>
			 </form>';
	}

		?>