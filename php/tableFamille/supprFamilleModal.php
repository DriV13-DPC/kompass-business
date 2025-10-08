<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	if(!empty($_GET['id'])){
		$idFamille = $_GET['id'];
		$sql="SELECT * FROM famille WHERE id = '$idFamille'";
		$smt = $bdd->query($sql);
		$result = $smt->fetch();
		echo '<form method="post" > 
                        <input type="hidden"  name="idFamille" value="'. $result['id'] .'" />
                            <input type="hidden"  name="action" value="deleteFamille" />
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalSupprLabel">Etes-vous sûr de vouloir supprimer la famille: '. $result['designation'] .'</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Non</button>
                                    <button type="submit" class="btn btn-primary" >Oui</button>
                                </div>
                            </div>
                    </form>'

		;
	}
?>