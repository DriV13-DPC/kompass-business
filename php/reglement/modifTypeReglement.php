<?php 
    require_once('./../../config/var_nmclt.php');
    require_once('./../../config/conx.php');

    $bdd = conx_bdd();

    if(!empty($_GET['id'])){

        $idReglement = $_GET['id'];
        $sql='SELECT
          r.montant as regMontant,
          r.idMoyen,
          r.commentaire,
          f.id,
          f.montant,
          c.nom,
          c.prenom,
          c.email,
          c.tel,
          f.solde,
          b.num
            FROM reglement r left outer join facture f on r.idFact = f.id left outer join bdsav b  on f.idbdsav = b.num left outer join clients c  on b.numcli = c.numcli WHERE r.id = '. $idReglement;
        $smt = $bdd->query($sql);
        $reglementInfo = $smt->fetch();
        $idFacture = $reglementInfo['id'];
        $reglementReq = $bdd->query('SELECT * FROM reglement WHERE idFact ='. $idFacture);
        $regList = $reglementReq->fetchAll();
        $listMP = $bdd->query("SELECT * FROM moyendepaiement ");
        $MP = $listMP->fetchAll();
        $sumReg = 0;
        $maxValue = $reglementInfo['regMontant'] + $reglementInfo['solde'];
        foreach ($regList as $row2 => $reg) {
            $sumReg += $reg['montant'];
        }
        echo '<form method="post" >
        <div class="modal-header">
                <h5 class="modal-title" id="modalTitre">Modification du règlement de '. $reglementInfo['regMontant'] .'€ : '.NFAC.'-'. $idFacture .' '. $reglementInfo['nom'].' '.$reglementInfo['prenom'].'</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div  style="padding-left: 25;" class="row form-row pb-2 align-items-center">
                    <div class="col-5">
                        <label for="montant">Montant </label>
                        <input step="any" type="number" max="'. $maxValue .'" name="montant" id="montant'. $idReglement .'" class="form-control" required value="'. $reglementInfo['regMontant'] .'" />
                      </div>
                      <div class="col-6">
                          <label for="mp"> Méthode de paiement </label> 
                          <select class="form-control methodeClass" name="methode" tabindex="11" id="methode'. $idReglement .' required">';

                           foreach ($MP as $row => $moyen) {
                            if($moyen['id'] == $reglementInfo['idMoyen']){
                                echo '<option selected value="'.$moyen['id'] . '">'. $moyen['moyen'] . '</option>';
                              }else {
                                echo '<option value="'.$moyen['id'] . '">'. $moyen['moyen'] . '</option>';
                              }
                            }
                          echo  '   </select>
                      </div>
                 </div>
                <input type="text" name="idReg" id="idReglement" hidden value="'. $idReglement .'" />
                <input type="text" name="action" id="actionReglement" hidden value="modifReglement" />';

                echo '<table class="mx-auto col-12" style="border: 1px solid #333;">
                                <thead>
                                    <tr style=" text-align: center;">
                                        <th colspan="3" style="padding: 0.75rem; font-size: 1rem; font-weight: bold;background-color: #343a40; color: #fff">Règlements effectués - Rappel montant total : '.number_format ($reglementInfo['montant'],2).'€</th>
                                    </tr>
                                </thead>
                                <tbody>';
                        $flagAccompte = '';
                        foreach ($regList as $row3 => $reg) {
                            if($reg['devisAccompteID'] > 0 || $reg['idBonCmd'] > 0){
                              $flagAccompte = "(acccompte)";
                            } else {
                              $flagAccompte = '';
                            }
                            foreach ($MP as $rowM => $moyenVal) {
                                if($moyenVal['id'] == $reg['idMoyen']){

                                  // Affichage de la ligne concernée par la modification en surligné
                                    switch ($reg['id']) {

                                      case $idReglement : 
                                        echo '<tr style="border: 1px solid #333; text-align: center; background-color: #BEDCF0;">';
                                        break ;

                                      default  : 
                                        echo '<tr style="border: 1px solid #333; text-align: center; ">';
                                    }
                                     echo '<td>'.date('d-m-Y', strtotime($reg['date'])).' </td>
                                    <td>'. $moyenVal['moyen'].''. $flagAccompte .'</td>
                                    <td style="moyen-weight: bold;">'.number_format ($reg['montant'],2).' €</td>
                                </tr>';
                                }
                            }
                        }
                        $reste = $reglementInfo['solde'] ;
          echo '
              <tr style="border: 1px solid #333;"><td style="font-size: 1.5rem; font-weight: bold;padding-left:70px;"> Réglé :</td><td /><td style="font-size: 1.5rem; font-weight: bold;text-align: end;padding-right:50px;">'.number_format ($sumReg,2).' € </td></tr>
              <tr style="background-color: #FF4C4C;;color:#f8f9fa;"><td style="font-size: 1.5rem; font-weight: bold;padding-left:70px;"> Solde dû :</td> <td /><td id="resteDu" style="font-size: 1.5rem; font-weight: bold;text-align: end;padding-right:50px;">'.number_format (round($reste,2),2).' €</td></tr></tbody></table>
              <div class="form-group">
                <label for="commentaireLabel">Commentaire</label>
                <textarea class="form-control" name="commentaire" id="commentaire" rows="3">'. $reglementInfo['commentaire'].'</textarea>
              </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
                <button class="btn px-4 btn-outline-danger btn-rounded z-depth-0" tabindex="20" id="reglerFactureBtn" type="submit">Valider</button>
            </div>
            </form>'
        ;
    }
?>