
<?php 
    require_once('./../../config/conx.php');

    $bdd = conx_bdd();

    if(!empty($_GET['idseg'])){
        $idSegment = $_GET['idseg'];
        $sql="SELECT * FROM segmentation WHERE idsegment = '$idSegment'";
        $smt = $bdd->query($sql);
        $result = $smt->fetch();
        echo '<div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">'. $result['nomsegment'] .'</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="confTxt'. $result['idsegment'] .'"></div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="nomseg'. $result['idsegment'] .'">Nom du Segment</label>
                                        <input type="text" name="nomseg'. $result['idsegment'] .'" id="nomModif" class="form-control " placeholder="Nom du Segment" value="'. $result['nomsegment'] .'" />
                                    </div>
                                <div class="form-group">
                                    <label for="comm'. $result['idsegment'] .'">Commentaire</label>
                                    <textarea rows="5" cols="45" style="resize:none;" name="comm'. $result['idsegment'] .'" id="commentaireModif" class="form-control">'.$result['commentaire'].'</textarea>
                                </div>
                                <div>
                                    <input type="text" name="id'. $result['idsegment'] .'" id="idModif" hidden value="'. $result['idsegment'] .'" />
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                                <button type="button" class="btn btn-primary" onclick="modifySegment('. $result['idsegment'] .', \'confTxt\')">Valider</button>
                            </div>'
        ;
    }
?>