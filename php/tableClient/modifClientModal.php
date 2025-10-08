
<?php 
    require_once('./../../config/conx.php');

    $bdd = conx_bdd();

    if(!empty($_GET['id'])){
        $idClient = $_GET['id'];
        $sql="SELECT * FROM clients WHERE numcli = '$idClient'";
        $smt = $bdd->query($sql);
        $result = $smt->fetch();

        $sql = "SELECT nomsegment FROM `segmentation`";
        $smt = $bdd->query($sql);
        $segment = $smt->fetchAll();   

        echo '<div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">'. $result['nom'] .' '. $result['prenom'] .'</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="confTxt'. $result['numcli'] .'"></div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="nom'. $result['numcli'] .'">Nom</label>
                                        <input type="text" name="nom'. $result['numcli'] .'" id="nomModif" class="form-control " placeholder="Nom" value="'. $result['nom'] .'" />
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="prenomModal'. $result['numcli'] .'">Prénom</label>
                                        <input type="text" name="prenomModif'. $result['numcli'] .'" id="prenomModif" class="form-control " placeholder="Prénom" value="'. $result['prenom'] .'" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="tel'. $result['numcli'] .'">Téléphone</label>
                                    <input type="text" name="tel'. $result['numcli'] .'" id="telModif" class="form-control" value="'. $result['tel'] .'" />
                                </div>
                                <div class="form-group">
                                    <label for="ad'. $result['numcli'] .'">Adresse</label>
                                    <input type="text" name="ad'. $result['numcli'] .'" id="adModif" class="form-control" value="'. $result['adresse'] .'" />
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-3">
                                        <label for="cp'. $result['numcli'] .'">Code Postal</label>
                                        <input type="text" name="cp'. $result['numcli'] .'" id="cpModif" class="form-control" value="'. $result['cp'] .'" />
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label for="vi'. $result['numcli'] .'">Ville</label>
                                        <input type="text" name="vi'. $result['numcli'] .'" id="viModif" class="form-control" value="'. $result['ville'] .'" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="mail'. $result['numcli'] .'">E-mail</label>
                                    <input type="text" name="mail'. $result['numcli'] .'" id="mailModif" class="form-control" value="'. $result['email'] .'" />
                                </div>
                                <div class="form-group">
                                    <label for="email_cc'. $result['numcli'] .'">E-mail CC (séparer par des virgules)</label>
                                    <textarea name="email_cc'. $result['numcli'] .'" id="emailCcModif" class="form-control" rows="2" placeholder="email1@email.com, email2@email.com">'. $result['email_cc'] .'</textarea>
                                    <small class="form-text text-muted">Vous pouvez saisir plusieurs adresses email séparées par des virgules</small>
                                </div>

                                <div class="form-group">
                                    <label for="segment'. $result['numcli'] .'">Segment</label>
                                    <select name="segment" id="segModif" class="form-control">
                                        <option value="">Veuillez choisir une catégorie</option>';
                                        foreach ($segment as $key => $val) {
                                            echo '<option value="'.$val["nomsegment"].'"'.(($result["segment"] == $val["nomsegment"]) ? "selected" : "").'>'.strtoupper($val["nomsegment"]).'</option>';
                                        }
                                        echo '
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input type="text" hidden name="rem'. $result['numcli'] .'" id="remModif" class="form-control" value="'. $result['remise'] .'" />
                                </div>
                                <div>
                                    <input type="text" name="id'. $result['numcli'] .'" id="idModif" hidden value="'. $result['numcli'] .'" />
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                                <button type="button" class="btn btn-primary" onclick="modifyClient('. $result['numcli'] .', \'confTxt\')">Valider</button>
                            </div>'

        ;
    }
?>