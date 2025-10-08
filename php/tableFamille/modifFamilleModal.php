
<?php 
    require_once('./../../config/conx.php');

    $bdd = conx_bdd();

    if(!empty($_GET['id'])){
        $idFamille = $_GET['id'];
        $sql="SELECT * FROM famille WHERE id = '$idFamille'";

        $smt = $bdd->query($sql);
        $result = $smt->fetch();
        $tvaVal= $result['tva']*100;

        echo '<form method="post" >
        <div class="modal-header">
                <h5 class="modal-title" id="modalTitre">Modification : '. htmlspecialchars($result['designation']) .'</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="designation'. $result['id'] .'">Designation</label>
                        <input type="text" name="designation" id="designationModif'. $result['id'] .'" class="form-control" required value="'. htmlspecialchars($result['designation']) .'" />
                    </div>
                   <div class="col-md-5" >
                         <label for="tva">TVA(%)</label>
                        <input type="text" name="tva" id="tva'. $result['id'] .'" class=" form-control" value="'. $tvaVal .'" required />
                    </div>
                </div>
                <input hidden name="action" id="action2" value="modif" ></input>
                <input type="text" name="id" id="idModif" hidden value="'. $result['id'] .'" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                <button class="btn btn-outline-danger btn-rounded z-depth-0 my-4 " tabindex="20" id="modifArticleBtn" type="submit">Valider</button>
            </div>
          </form>'
        ;
    }
?>