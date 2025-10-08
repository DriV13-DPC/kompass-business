<?php 
	require_once('./../../config/conx.php');

    $bdd = conx_bdd();

	if(!empty($_GET['idseg'])){
		$idSegment = $_GET['idseg'];
		$sql="SELECT * FROM segmentation WHERE idsegment = '$idSegment'";
		$smt = $bdd->query($sql);
		$result = $smt->fetch();
		echo '<form method=\'post\' > 
                        <input type=\'hidden\'  name=\'idsegment\' value="'. $result['idsegment'] .'" />
                            <input type=\'hidden\'  name=\'action\' value=\'deletesegment\' />
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Etes-vous sûr de vouloir supprimer le segment '. $result['nomsegment'] .'</h5>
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