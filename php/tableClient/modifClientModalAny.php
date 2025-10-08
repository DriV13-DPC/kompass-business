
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
        echo '
                                <form id="modifClientForm" >
                                <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">'. $result['nom'] .' '. $result['prenom'] .'</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="nom">Nom</label>
                                            <input type="text" name="nom" id="nomModif" class="form-control " placeholder="Nom" value="'. $result['nom'] .'" />
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="prenomModal">Prénom</label>
                                            <input type="text" name="prenomModif" id="prenomModif" class="form-control " placeholder="Prénom" value="'. $result['prenom'] .'" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tel">Téléphone</label>
                                        <input type="text" name="tel" id="telModif" class="form-control" value="'. $result['tel'] .'" />
                                    </div>
                                    <div class="form-group">
                                        <label for="ad">Adresse</label>
                                        <input type="text" name="ad" id="adModif" class="form-control" value="'. $result['adresse'] .'" />
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-3">
                                            <label for="cp">Code Postal</label>
                                            <input type="text" name="cp" id="cpModif" class="form-control" value="'. $result['cp'] .'" />
                                        </div>
                                        <div class="form-group col-md-5">
                                            <label for="vi">Ville</label>
                                            <input type="text" name="vi" id="viModif" class="form-control" value="'. $result['ville'] .'" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="mail">E-mail</label>
                                        <input type="text" name="mail" id="mailModif" class="form-control" value="'. $result['email'] .'" />
                                    </div>
<div class="form-group">
    <label for="email_cc">E-mail CC (séparer par des virgules)</label>
    <textarea name="email_cc" id="emailCcModif" class="form-control" rows="2" placeholder="email1@email.com, email2@email.com">'. $result['email_cc'] .'</textarea>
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
                                    <div>
                                        <input type="text" name="id" id="idModif" hidden value="'. $result['numcli'] .'" />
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