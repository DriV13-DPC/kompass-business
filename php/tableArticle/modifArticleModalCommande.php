
<?php 
    require_once('./../../config/conx.php');

    $bdd = conx_bdd();

    if(!empty($_GET['id'])){
        $idArticle = $_GET['id'];
        $sql="SELECT * FROM article WHERE id = '$idArticle'";
        $listFamille= $bdd->query("SELECT * FROM famille ");

        $smt = $bdd->query($sql);
        $result = $smt->fetch();

        $arrayType = array('0' => 'Service',
                           '1' => 'Materiel' );

        echo '<form id="modifModalForm" method="post" >
        <div class="modal-header">
                <h5 class="modal-title" id="modalTitre">Complétion de l\'article : '. htmlspecialchars($result['designation']) .'</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="confTxt'. $result['id'] .'"></div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="designation'. $result['id'] .'">Designation</label>
                        <input type="text" name="designation" id="designationModif'. $result['id'] .'" class="form-control designationClass2 " value="'. htmlspecialchars($result['designation']) .'"  ></input>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-md-5" >
                        <label for="famille"> Famille Article </label> 
                        <select class="form-control familleClass2" name="famille" tabindex="11" id="famille'. $result['id'] .'">';

               foreach ($listFamille as $row => $famille) {
                    if( $result['famille'] == $famille['id']){
                        echo '<option selected="true" data-attrtva="'. $famille['tva'] .'"  value="'.$famille['id'] . '">'. $famille['designation'] . '</option>';
                    }
                    else {
                        echo '<option data-attrtva="'. $famille['tva'] .'"  value="'.$famille['id'] . '">'. $famille['designation'] . '</option>';
                    }
                }


              echo  '   </select>
                     </div>
                     <div class="col-md-5" > 
                        <label for="type">Type</label>
                       <select class="form-control typeClass2" name="type" tabindex="12" id="type'. $result['id'] .'">';
                            
               foreach ($arrayType as $row => $type) {
                    if( $result['type'] == $type){
                        echo '<option selected="true" value="'. $type .'">'. $type .' </option>';
                    }
                    else{
                        echo '<option value="'. $type .'">'. $type .'</option>';
                    }
               }
               echo ' </select>
                    </div>
                 </div>
                  <div class="my-3">
                      <div class="row align-content-md-center">
                          <div class="col-md-2">
                              <b>Prix Achat</b>
                              <input tabindex="13" value="'. $result['prixAchat'] .'" type="text" name="prixAchat" id="prixAchat'. $result['id'] .'" class="form-control prixAchatClass2" required />
                          </div>
                          <div class="col-md-2">
                             <b>Prix V. HT</b>
                             <input tabindex="14" value="'. $result['prixHT'] .'" type="text" name="prixHT" id="prixHT'. $result['id'] .'" class="form-control prixHTClass2"  required />
                          </div>
                          <div class="col-md-2">
                              <b >Marge(%)</b>
                            <input tabindex="15" value="'. $result['margePourcent'] .'" type="text" name="margePourcent" id="margePourcent'. $result['id'] .'" class="form-control margePourcentClass2" required />
                          </div>
                          <div class="col-md-2">
                            <b >Marge </b>
                            <input tabindex="16" value="'. $result['margeNum'] .'" type="text" name="margeNum" id="margeNum'. $result['id'] .'" class="form-control margeNumClass2" required />
                          </div>
                          <div class="col-md-2">
                            <b >TVA (%)</b>
                            <div class="form-control" >
                              <input value="'. $result['tva'] .'"type="text" name="TVA" id="TVA'. $result['id'] .'" class="form-control TVAClass2" hidden />
                              <div class="TVAvalue2" >'. $result['tva'] .'</div>
                            </div>
                          </div>
                          <div class="col-md-2">
                              <b>Prix TTC</b>
                            <input tabindex="17" value="'. $result['prixTTC'] .'" type="text" name="prixTTC" id="prixTTC'. $result['id'] .'" class="form-control prixTTCClass2" required />
                          </div>
                      </div>
                    </div>
                    <div class="form-row my-3">
                        <div class="col-md-5" >
                             <label for="quantite">Quantité Initial</label>
                            <input type="text" name="quantite" id="quantite'. $result['id'] .'" class=" form-control quantiteClass2"  tabindex="19" value="'. $result['quantite'].'" required />
                        </div>
                    </div>
                <div>
                <input hidden name="action" id="action2" value="modif" ></input>
                <input type="text" name="id" id="idModif" hidden value="'. $result['id'] .'" />

                <span>Attention l\'article sera considéré comme complété après validation.</span> 
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                <button class="btn btn-outline-danger btn-rounded z-depth-0 my-4 " tabindex="20" id="modifArticleBtn" type="submit">Valider</button>
            </div>
            </form>'
        ;
    }
?>