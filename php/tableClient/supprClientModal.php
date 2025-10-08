<?php 
	require_once('./../../config/conx.php');

    $bdd = conx_bdd();

	if(!empty($_GET['id'])){
		$idClient = $_GET['id'];
		$sql="SELECT * FROM clients WHERE numcli = '$idClient'";
		$smt = $bdd->query($sql);
		$result = $smt->fetch();
		echo '<form method=\'post\' > 
                        <input type=\'hidden\'  name=\'idclient\' value="'. $result['numcli'] .'" />
                            <input type=\'hidden\'  name=\'action\' value=\'deleteclient\' />
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Etes-vous sûr de vouloir supprimer le client '. $result['nom'] .' '. $result['prenom'] .'</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">non</button>
                                    <button type="submit" class="btn btn-primary" >oui</button>
                                </div>
                            </div>
                    </form>'

		;
	}
?>

<!-- <form method='post' > 
                        <input type='hidden'  name='idclient' value="1" />
                            <input type='hidden'  name='action' value='deleteclient' />
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Etes-vous sûr de vouloir supprimer le client</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">non</button>
                                    <button type="submit" class="btn btn-primary" >oui</button>
                                </div>
                            </div>
                    </form> -->