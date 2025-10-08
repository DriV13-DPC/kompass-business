<?php 
    require_once('./../../config/conx.php');

    $bdd = conx_bdd();

    if(!empty($_GET['id'])){
        $idF = $_GET['id'];
        $sql="SELECT * FROM fournisseur WHERE id = '$idF'";
        $smt = $bdd->query($sql);
        $result = $smt->fetch();
        echo '
            <form method="post" id="modifFournisseurForm" >
                <div class="modal-header">
                    <h5 class="modal-title" id="societeLabel">'. $result['societe'] .'</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="nom">Societe</label>
                                    <input type="text" name="societe" id="societeModif" class="form-control " placeholder="Societe" value="'. $result['societe'] .'" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="tel">Téléphone</label>
                                <input type="text" name="tel" id="telModif" class="form-control" value="'. $result['tel'] .'" />
                            </div>
                            <div class="form-group">
                                <label for="adresse">Adresse</label>
                                <input type="text" name="adresse" id="adModif" class="form-control" value="'. $result['adresse'] .'" />
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="cp">Code Postal</label>
                                    <input type="text" name="cp" id="cpModif" class="form-control" value="'. $result['cp'] .'" />
                                </div>
                                <div class="form-group col-md-5">
                                    <label for="vi">Ville</label>
                                    <input type="text" name="ville" id="viModif" class="form-control" value="'. $result['ville'] .'" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="mail">E-mail</label>
                                <input type="text" name="email" id="mailModif" class="form-control" value="'. $result['email'] .'" />
                            </div>
                            <div>
                                <input type="text" name="id" id="idModif" hidden value="'. $result['id'] .'" />
                                <input name="action" id="actionModif" hidden value="modif" />
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                        <button type="submit" class="btn btn-primary" ">Valider</button>
                    </div>
                        </form>'

        ;
    }
?>