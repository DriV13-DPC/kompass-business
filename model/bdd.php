<?php
global $bdd ; 

require_once __DIR__.'/../config/var_nmclt.php';
require_once __DIR__.'/../config/conx.php';

$bdd = conx_bdd();

function add_article($famille, $designation, $quantite, $type, $prixAchat, $prixHT, $margePourcent, $margeNum, $tva, $prixTTC){
  global $bdd;
  $sth2= $bdd->prepare("INSERT INTO article (famille, designation, quantite, type, prixAchat, prixHT, margePourcent, margeNum, tva, prixTTC) VALUES (:fam, :des, :qua, :typ, :priA, :priH, :marP, :marN, :tva, :priT)");
  $rs2 = $sth2->execute(array(':fam' => $famille,
                              ':des' => $designation,
                              ':qua' => $quantite,
                              ':typ' => $type,
                              ':priA' => $prixAchat,
                              ':priH' => $prixHT,
                              ':marP' => $margePourcent,
                              ':marN' => $margeNum,
                              ':tva' => $tva,
                              ':priT' => $prixTTC
                               ));
    if ($rs2) return $bdd->lastInsertId();
    return false;
}

function modif_article($id, $famille, $designation, $quantite, $type, $prixAchat, $prixHT, $margePourcent, $margeNum, $tva, $prixTTC){
  global $bdd;
  $sth4= $bdd->prepare("UPDATE article SET famille = :fam,
                                           designation = :des,
                                           quantite = :qua,
                                           type = :typ,
                                           prixAchat = :priA,
                                           prixHT = :priH,
                                           margePourcent = :marP,
                                           margeNum = :marN,
                                           tva = :tva,
                                           prixTTC = :priT 
                                           WHERE id = :id ");
  $rs4 = $sth4->execute(array(':fam' => $famille,
                              ':des' => $designation,
                              ':qua' => $quantite,
                              ':typ' => $type,
                              ':priA' => $prixAchat,
                              ':priH' => $prixHT,
                              ':marP' => $margePourcent,
                              ':marN' => $margeNum,
                              ':tva' => $tva,
                              ':priT' => $prixTTC,
                              ':id' => $id
                               ));
    if ($rs4) return $designation;
    return false;
}

// function modifClient($nom, $prenom, $tel, $ad, $cp, $vi, $mail, $id, $seg){
//   global $bdd;
//   $req= $bdd->prepare("UPDATE clients SET tel = :tel,
//                                            nom = :nom,
//                                            prenom = :prenom,
//                                            adresse = :adresse,
//                                            cp = :cp,
//                                            ville = :ville,
//                                            email = :email,
//                                            segment = :seg
//                                            WHERE numcli = :id ");
//   $rs = $req->execute(array(':tel' => $tel,
//                               ':nom' => $nom,
//                               ':prenom' => $prenom,
//                               ':adresse' => $ad,
//                               ':cp' => $cp,
//                               ':ville' => $vi,
//                               ':email' => $mail,
//                               ':seg' => $seg,
//                               ':id' => $id
//                                ));
//     if ($rs) return $id;
//     return false;
// }
function modifClient($nom, $prenom, $tel, $ad, $cp, $vi, $mail, $id, $seg, $email_cc = null){
  global $bdd;
  $req= $bdd->prepare("UPDATE clients SET tel = :tel,
                                           nom = :nom,
                                           prenom = :prenom,
                                           adresse = :adresse,
                                           cp = :cp,
                                           ville = :ville,
                                           email = :email,
                                           email_cc = :email_cc,
                                           segment = :seg
                                           WHERE numcli = :id ");
  $rs = $req->execute(array(':tel' => $tel,
                              ':nom' => $nom,
                              ':prenom' => $prenom,
                              ':adresse' => $ad,
                              ':cp' => $cp,
                              ':ville' => $vi,
                              ':email' => $mail,
                              ':email_cc' => $email_cc,
                              ':seg' => $seg,
                              ':id' => $id
                               ));
    if ($rs) return $id;
    return false;
}


function add_famille($designationFamille, $TVAFamille){
  global $bdd;
  $floatTVA = 0;
  if( $TVAFamille >= 1){
    $floatTVA = $TVAFamille / 100;
  }
  else {
    $floatTVA = $TVAFamille;
  }
  $sth3 = $bdd->prepare("INSERT INTO famille (designation, tva) VALUES (:des, :tva)");
  $rs3 = $sth3 ->execute(array(':des' => $designationFamille,
                               ':tva' => $floatTVA
                              ));
    if ($rs3) return $bdd->lastInsertId();
    return false;
}

function modif_famille($id, $designationFamille, $TVAFamille){
  global $bdd;
  $floatTVA = 0;
  $tvaView = 0 ;
  if( $TVAFamille > 1){
    $tvaView = $TVAFamille;
    $floatTVA = $TVAFamille / 100;
  }
  else {
    $floatTVA = $TVAFamille;
    $tvaView = $TVAFamille * 100;
  }
  $sth5 = $bdd->prepare("UPDATE famille SET designation = :des, tva = :tva WHERE id = :id");

  $rs5 = $sth5 ->execute(array(':des' => $designationFamille,
                               ':tva' => $floatTVA,
                               ':id' => $id
                              ));
  $updateTtcOfAllArticle = $bdd->prepare("UPDATE article SET tva = :newTVA, prixTTC = prixHT * (1 + :tvaFactor) WHERE famille = :idFamille");
  $updateResult = $updateTtcOfAllArticle->execute(array(':newTVA' => $tvaView, 
                                                        ':tvaFactor' => $floatTVA, 
                                                        ':idFamille' => $id, ));

    if ($rs5) return $designationFamille;
    return false;
}

function entreArticle($idGestion,  $quantiteGestion ){
    global $bdd;

    $hist = $bdd->prepare("INSERT INTO historique (date, article, quantite, entre) VALUES (:date,  :article , :quantite, :entre )");
    $exHist = $hist->execute(array(':date' => date("Y-m-d"), 
                                  ':article' => $idGestion , 
                                  ':quantite' => $quantiteGestion , 
                                  ':entre' => 1
                                  ));
    $stockReq = $bdd->query('SELECT quantite FROM article WHERE id ='. $idGestion );
    $temp = $stockReq->fetch();

    $newStock = $temp['quantite'] + $quantiteGestion;


    $sth = $bdd->prepare("UPDATE article SET quantite = :newStock WHERE id = :id");
    $gs = $sth->execute(array(':id' => $idGestion, 
                              ':newStock' => $newStock 
                             ));
    if ($gs) return $idGestion;
    return false; 
}

function sortieArticle($idGestion,  $quantiteGestion ){
    global $bdd;
    
    $typeReq = $bdd->query('SELECT type FROM article WHERE id =' . $idGestion);
    $typeSTR = $typeReq->fetch();

    if(strcmp ($typeSTR['type'], 'Service') !== 0) {
      $hist = $bdd->prepare("INSERT INTO historique (date, article, quantite, entre) VALUES (:date,  :article , :quantite, :entre )");
      $exHist = $hist->execute(array(':date' => date("Y-m-d"), 
                                    ':article' => $idGestion , 
                                    ':quantite' => $quantiteGestion , 
                                    ':entre' => 0
                                    ));
      $stockReq = $bdd->query('SELECT quantite FROM article WHERE id ='. $idGestion );
      $temp = $stockReq->fetch();

      $newStock = $temp['quantite'] - $quantiteGestion;


      $sth = $bdd->prepare("UPDATE article SET quantite = :newStock WHERE id = :id");
      $gs = $sth->execute(array(':id' => $idGestion, 
                                ':newStock' => $newStock 
                               ));
      if ($gs) return $idGestion;
      return false; 

    } else {

      return false; 

    }
    
}

function reglerFacture($method, $montant, $id, $commentaire){
  global $bdd;

  $solReq = $bdd->query('SELECT solde FROM facture WHERE id =' . $id);
  $factureData = $solReq->fetch();

  //Supprime les sauts de lignes dans le commentaire
  $commentaire = preg_replace( "/\r|\n/", " ", $commentaire );


  $sth = $bdd->prepare("INSERT INTO reglement (id, idFact, idMoyen, montant, date, commentaire) VALUES (NULL, :idFact,  :idMoyen , :montant, :date, :commentaire )");

  $rs = $sth->execute(array(':idFact' => $id, 
                            ':idMoyen' => $method,
                            ':montant' => $montant,
                            ':date' => date("Y-m-d"),
                            ':commentaire' => $commentaire
                           ));

  $update = $bdd->prepare("UPDATE facture SET solde = :newSolde WHERE id = :id");
  $val= $factureData['solde'] - $montant;
  $gs = $update->execute(array(':id' => $id, 
                               ':newSolde' => $val 
                         ));

    if ($rs) return $montant . '€ à bien été déduit de la facture '.NFAC.'-'.$id;
    return false;
}

function modifFacture($date, $jsonArticle, $idBdsav, $tarif, $soldeDu, $idFactureIndp){
  global $bdd;
  if( $idBdsav > 0 ){
    $savReq = $bdd->query('SELECT * FROM bdsav WHERE num =' . $idBdsav);
    $sav = $savReq->fetch();
    $idFact = $sav['idFacture'];

    $idList = $sav['factureList'];
    changeArticleList($jsonArticle, $idList, 0);

    $jsonList = json_decode($jsonArticle,true);


    $gth = $bdd->prepare("UPDATE facture SET solde = :soldeRestant, montant = :montantInit WHERE id = :id");
    $gs = $gth->execute(array(':id' => $idFact, 
                              ':soldeRestant' => $soldeDu,
                              ':montantInit' => $tarif
                             ));
    $gth = $bdd->prepare("UPDATE bdsav SET listArticle = :listArticle, tarif = :tarif WHERE num = :id");
    $gs = $gth->execute(array(':id' => $idBdsav, 
                              ':listArticle' => '{}',
                              ':tarif' => $tarif
                            ));
    if($gs) return $idFact ;
  }
  else if ($idFactureIndp > 0 ){

    $factIndpReq = $bdd->query('SELECT * FROM factureindependant WHERE id =' . $idFactureIndp);
    $factureIndp = $factIndpReq->fetch();
    $idFact = $factureIndp['idFacture'];

    $idList = $factureIndp['listID'];
    changeArticleList($jsonArticle, $idList, 0);

    $jsonList = json_decode($jsonArticle,true);


    $gth = $bdd->prepare("UPDATE facture SET solde = :soldeRestant, montant = :montantInit WHERE id = :id");
    $gs = $gth->execute(array(':id' => $idFact, 
                              ':soldeRestant' => $soldeDu,
                              ':montantInit' => $tarif
                             ));

    $gth = $bdd->prepare("UPDATE factureindependant SET listArticle = :listArticle WHERE id = :id");
    $gs = $gth->execute(array(':id' => $idFactureIndp, 
                              ':listArticle' => '{}'
                            ));
    if($gs) return $idFact ;
  }
 
  return false;
}

function modifFactureComment($idBdsav, $commentaire, $idFactureIndp){
  global $bdd;
  if( $idBdsav > 0 ){
    $gth = $bdd->prepare("UPDATE bdsav SET avisvend = :avisvend WHERE num = :id");
    $gs = $gth->execute(array(':id' => $idBdsav, 
                              ':avisvend' => $commentaire
                            ));
    return 1;
  }
  else if ($idFactureIndp > 0 ){
    $gth = $bdd->prepare("UPDATE factureindependant SET commentaire = :commentaire WHERE id = :id");
    $gs = $gth->execute(array(':id' => $idFactureIndp, 
                              ':commentaire' => $commentaire
                            ));
    return 1;
  }
  return 0;

}

function modifDevis($date, $jsonArticle, $devisID, $tarif, $commentaire){
  global $bdd;

  $idListReq = $bdd->query("SELECT listID FROM devisindependant WHERE id = $devisID");

  $listID = $idListReq->fetch()['listID'];
  changeArticleList($jsonArticle, $listID, 0);

  $gth = $bdd->prepare("UPDATE devisindependant SET tarif = :tarif, commentaire = :commentaire WHERE id = :devisID");
  $gs = $gth->execute(array(':devisID' => $devisID, 
                            ':tarif' => $tarif,
                            ':commentaire' => $commentaire
                          ));

  if($gs) return $devisID ;

  return false;
}


function addAccompte($devisID, $accompte, $methode){
  global $bdd;

  $prepAccompte = $bdd->prepare("INSERT INTO reglement (idFact, idMoyen, montant, date, devisAccompteID, commentaire) VALUES (:idFact, :idMoyen, :montant, :date, :devisAccompteID, :commentaire)");
  $result = $prepAccompte->execute(array(':idFact' => 0,
                               ':idMoyen' => $methode,
                               ':montant' => $accompte,
                               ':date' => date("Y-m-d"),
                               ':devisAccompteID' => $devisID,
                                ':commentaire' => ''));
  $getAccompteTot = $bdd->query("SELECT accompte FROM devisIndependant WHERE id = $devisID");
  $accompteTot = $getAccompteTot->fetch()['accompte'];

  $sum = $accompteTot + $accompte;

  $updateMontantAcc = $bdd->prepare("UPDATE devisIndependant SET accompte = :accompte WHERE id = :devisID");
  $result2 = $updateMontantAcc->execute(array(':accompte'=> $sum,
                                              ':devisID' => $devisID));

  if($result2) return $devisID ;
  return false;
}



// Fonction de mise a jour relatifs aux accomptes
function majAccompte($devisID, $accompte, $methode){
  global $bdd;

  $devisInfoReq = $bdd->query("SELECT * FROM devisindependant WHERE id=" . $devisID);
  $devisData = $devisInfoReq->fetch();

  $accMethode = 0;
  $accompte = floatval($accompte);
  if($devisData['accompte'] > 0){
    $getMethode = $bdd->query('SELECT idMoyen FROM reglement WHERE id = '. $devisData['accompteID']);
    $accMethode = $getMethode->fetch()['idMoyen']; // Methode de paiement de l'ancien accompte
  }
  if($accompte > 0){
    if($devisData['accompte'] != $accompte && $devisData['accompte'] > 0  ){ // CAS DEVIS AVEC ACCOMPTE + ACCOMPTE MODIFIE
      $updateReq = $bdd->prepare("UPDATE reglement SET idMoyen = :idMoyen, montant = :montant, date = :date WHERE id = :accompteID");
      $update = $updateReq->execute(array(':idMoyen'=>$methode,
                                          ':montant'=> $accompte,
                                          ':date' => date("Y-m-d"),
                                          ':accompteID' => $devisData['accompteID']));
    } else if ($devisData['accompte'] != $accompte && $devisData['accompte'] == 0  ){ // CAS DEVIS SANS ACCOMPTE -> NOUVEAU REGLEMENT ASSOCIE AU DEVIS SOUS FORME D'ACCOMPTE

      $prepAccompte = $bdd->prepare("INSERT INTO reglement (idFact, idMoyen, montant, date, devisAccompteID) VALUES (:idFact, :idMoyen, :montant, :date, :devisAccompteID)");
      $result = $prepAccompte->execute(array(':idFact' => 0,
                                   ':idMoyen' => $methode,
                                   ':montant' => $accompte,
                                   ':date' => date("Y-m-d"),
                                   ':devisAccompteID' => $devisID));
      $idOfAccompteReg = $bdd->lastInsertId();
      $updateIdAccReq = $bdd->prepare("UPDATE devisIndependant SET accompteID = :accompteID WHERE id = :devisID");
      $updateIdAccReq->execute(array(':accompteID' => $idOfAccompteReg,
                                     ':devisID' => $devisID));

    } else if ($devisData['accompte'] == $accompte && $methode != $accMethode ) { // CAS SI L'ACCOMPTE EST LE MEME MAIS SI LE MODE DE PAIEMENT EST DIFFERENT
      $changeMethodeReq = $bdd->prepare('UPDATE reglement SET idMoyen = :idMoyen WHERE id = :id');
      $changeMethodeReq->execute(array(':idMoyen' => $methode, 
                                       ':id' => $devisData['accompteID']));
    }
  }
  else if( $devisData['accompte'] > 0 && $accompte == 0 ) { // CAS DEVIS AVEC ACCOMPTE -> SANS ACCOMPTE : SUPPRESSION DU REGLEMENT EXISTANT
    $delAccReglement = $bdd->prepare("DELETE FROM reglement WHERE id = ". $devisData['accompteID']);
    $delAccReglement->execute();

    $removeAccData = $bdd->prepare("UPDATE devisIndependant SET accompteID = :accompteID WHERE id = :id");
    $removeAccData->execute(array(':accompteID'=>0,
                                  ':id' => $devisID));
  }
}

// function add_client($tel,  $nom , $prenom , $adresse , $cp , $ville , $email , $rem, $segment ){
//     global $bdd;
//     $sth = $bdd->prepare("INSERT INTO clients (tel, nom, prenom, adresse, cp, ville, email,  remise, segment) ".
//                          "VALUES (:tel,  :nom , :prenom , :adresse , :cp , :ville , :email , :rem , :segment)");

//     $rs = $sth->execute(array(':tel' => $tel, 
//                               ':nom' => $nom,
//                               ':prenom' => $prenom,
//                               ':adresse' => $adresse,
//                               ':cp' => $cp,
//                               ':ville' => $ville,   
//                               ':email' =>  $email,
//                               ':rem' => $rem,
//                               ':segment' => $segment
//                              ));
//     if ($rs) return $bdd->lastInsertId();
//     return false; 
// }
function add_client($tel,  $nom , $prenom , $adresse , $cp , $ville , $email , $rem, $segment, $email_cc = null ){
    global $bdd;
    $sth = $bdd->prepare("INSERT INTO clients (tel, nom, prenom, adresse, cp, ville, email, email_cc, remise, segment) ".
                         "VALUES (:tel,  :nom , :prenom , :adresse , :cp , :ville , :email , :email_cc, :rem , :segment)");

    $rs = $sth->execute(array(':tel' => $tel, 
                              ':nom' => $nom,
                              ':prenom' => $prenom,
                              ':adresse' => $adresse,
                              ':cp' => $cp,
                              ':ville' => $ville,   
                              ':email' =>  $email,
                              ':email_cc' => $email_cc,
                              ':rem' => $rem,
                              ':segment' => $segment
                             ));
    if ($rs) return $bdd->lastInsertId();
    return false; 
}


function add_segment($nomsegment, $commentaire){
  global $bdd;
  $sth = $bdd->prepare("INSERT INTO segmentation (idsegment, nomsegment, commentaire) ".
                       "VALUES (NULL, :nomsegment, :commentaire)");

  $rs = $sth->execute(array(':nomsegment' => $nomsegment, 
                            ':commentaire' => $commentaire
                           ));
  if ($rs) return $bdd->lastInsertId();
  return false; 
}


function changeClientSav($savID, $clientID){
  global $bdd;
  $req = $bdd->prepare("UPDATE bdsav SET numcli = :numcli WHERE num = :num");
  $res = $req->execute(array(':numcli' =>$clientID,
                             ':num' => $savID ));
  if($res) return $clientID;
  return false;
}

function changeClientFacture($factureID, $clientID){
  global $bdd;
  $req = $bdd->prepare("UPDATE factureindependant SET clientID = :clientID WHERE id = :id");
  $res = $req->execute(array(':clientID' =>$clientID,
                             ':id' => $factureID ));
  if($res) return $clientID;
  return false;
}


function changeClientDevis($devisID, $clientID){
  global $bdd;
  $req = $bdd->prepare("UPDATE devisIndependant SET clientID = :clientID WHERE id = :id");
  $res = $req->execute(array(':clientID' =>$clientID,
                             ':id' => $devisID ));
  if($res) return $clientID;
  return false;
}

function changeSociete($factureID, $societeID){
  global $bdd;


  $getData = $bdd->query("SELECT * FROM factureachat WHERE id =".$factureID);
  $data = $getData->fetch();


  $updateOldSociete = $bdd->prepare("UPDATE fournisseur SET soldeTotal = ROUND(soldeTotal - :soldeFacture, 2) WHERE id = :id");
  $updateOldSociete->execute(array(':soldeFacture' => $data['solde'],
                                   ':id' => $data['societeID'] ));
  $updateNewSociete = $bdd->prepare("UPDATE fournisseur SET soldeTotal = ROUND(soldeTotal + :soldeFacture,2) WHERE id = :id");
  $updateNewSociete->execute(array(':soldeFacture' => $data['solde'],
                                   ':id' => $societeID));
  $updateFactureSociete = $bdd->prepare("UPDATE factureachat SET societeID = :societeID WHERE id = :id");
  $res = $updateFactureSociete->execute(array(':societeID' => $societeID,
                                      ':id' => $factureID ));

  if($res) return $societeID;
  return false;

}

function changeClientCommande($commandeID, $clientID){
  global $bdd;
  $req = $bdd->prepare("UPDATE commande SET clientID = :clientID WHERE id = :id");
  $res = $req->execute(array(':clientID' =>$clientID,
                             ':id' => $commandeID ));
  if($res) return $clientID;
  return false;
}

function add_mach($label,  $marque , $couleur, $telClientData, $idClientData){
    global $bdd;
    $sth = $bdd->prepare("INSERT INTO machines (label, marque, couleur) ".
                         "VALUES (:label,  :marque , :couleur )");
    $rs = $sth->execute(array(':label' => $label, 
                              ':marque' => $marque,
                              ':couleur' => $couleur,
                             ));
    if ($idClientData > 0 ){
      $returnArray = array(
      'machID' => $bdd -> lastInsertId(),
      'lastPageIdClient' => $idClientData,
      'lastPageTelClient' => $telClientData,
      );
    }
    else {
      $returnArray = array(
        'machID' => $bdd -> lastInsertId(),
        'lastPageIdClient' => $idClientData,
        'lastPageTelClient' => '',);
    }
    
    if ($rs) return $returnArray;
    return false; 
}
function ajout_declarant($nom_dec, $prenom_dec, $tel_dec, $telClientData, $idClientData)
{
  global $bdd;

  try {
    $dec = $bdd->prepare("INSERT INTO declarant (nom_dec, prenom_dec, tel_dec,client_ID) VALUES (:nom_dec, :prenom_dec, :tel_dec, :idClientData)");
    $res = $dec->execute(array(
      ':nom_dec' => $nom_dec,
      ':prenom_dec' => $prenom_dec,
      ':tel_dec' => $tel_dec,
      ':idClientData' => $idClientData,
    ));

    if ($res) {
      $lastInsertId = $bdd->lastInsertId();
      $returnArray = array(
        'dec_ID' => $lastInsertId,
        'lastPageIdClient' => $idClientData,
        'lastPageTelClient' => $telClientData,
      );

      if ($idClientData <= 0) {
        $returnArray['lastPageTelClient'] = '';
      }

      return $returnArray;
    } else {
      // Capture d'erreur détaillée
      $errorInfo = $dec->errorInfo();
      error_log("Erreur lors de l'insertion du déclarant: " . $errorInfo[2]);
      return false;
    }
  } catch (PDOException $e) {
    error_log("Erreur SQL: " . $e->getMessage());
    return false;
  }
}

function newFacture($idBdsav) {
  global $bdd;

  $listReq = $bdd->query('SELECT * FROM bdsav WHERE num ='. $idBdsav );
  $sav = $listReq->fetch();

  $listID = $sav['factureList'];
  $jsonList =json_decode( getListById($listID) , true ); // Nouvelle version des listes d'articles
  // $jsonList = json_decode($sav['listArticle'],true); // Old version


  $req = 'SELECT * FROM article where id in (';
  foreach ($jsonList as $key => $value) {
      $req = $req.' ' . $value['id'] . ',';
  }
  $req = rtrim($req, ",") . ')';
  $res = $bdd->query($req);

  $totalGlobal = 0;
  $TotalHT = 0;
  $TotalTVA = 0; 
  $TotalRemise = 0;
  if( count($jsonList) > 0) {
    while ($donnees = $res->fetch()){
          $j = 0;
          foreach ($jsonList as $key => $value) {
              if($jsonList[$key]['id'] == $donnees['id']){
              $j=$key;
            }
          }
        $prixRemise = floatval($jsonList[$j]['baseHT']);
        $remiseVal = floatval($jsonList[$j]['remise']);

        $TVA = 1 + (floatval($donnees['tva']))/100;

        if($remiseVal > 0){
          if(strpos($jsonList[$j]['remise'], '%')){
            if($jsonList[$j]['prixArbitraire'] > 0) { // Cas  % ET Prix Arbitraire

              $prixRemise = floatval($jsonList[$j]['prixArbitraire']) * (1 - ($remiseVal/100));
            } else { // Cas % UNIQUEMENT

              $prixRemise = floatval($prixRemise) * (1 - ($remiseVal/100));
            }
          }
          else {

            
            $HT = floatval($jsonList[$j]['baseHT']);
            $TTC = floatval($jsonList[$j]['baseTTC']);
            $Q = $jsonList[$j]['quantite'];

            if($jsonList[$j]['prixArbitraire'] > 0) { // Cas  € ET Prix Arbitraire
              $prixRemise = (floatval($jsonList[$j]['prixArbitraire']) - $remiseVal);

            }
            else { // Cas € UNIQUEMENT
              $prixRemise = (floatval($jsonList[$j]['baseHT']) - $remiseVal);
              $TotalRemise += $Q *($TTC-($TVA*($HT-$remiseVal)));
            }
          }
        }
        else{
          if($jsonList[$j]['prixArbitraire'] > 0) {
            $prixRemise = floatval($jsonList[$j]['prixArbitraire']);
          }
          else{
          }
        }
          $totalLocal = floatval ($prixRemise)*$jsonList[$j]['quantite']*$TVA;
          $totalGlobal += $totalLocal;

        }
      }
  $sth = $bdd->prepare("INSERT INTO facture (id, idBdsav, solde, date, montant, idFactureIndp) ".
                       "VALUES (:id, :idBdsav, :solde, :date , :montant, :idFactureIndp)");
  $rs = $sth->execute(array(':id' => NULL, 
                            ':idBdsav' => $idBdsav,
                            ':solde' => round($totalGlobal,2,PHP_ROUND_HALF_UP),
                            ':date' => date("Y-m-d"),
                            ':montant' => round($totalGlobal,2,PHP_ROUND_HALF_UP),
                            ':idFactureIndp' => -1,
                           ));

  return $bdd->lastInsertId();
}

function addFactureIndependant($clientID, $commentaire, $jsonList) {
  global $bdd;

  $listArticleSTR = $jsonList;

  $jsonList = json_decode($jsonList,true);

  //Sortie d'articles
  foreach ($jsonList as $key => $value) {
      sortieArticle($value['id'],$value['quantite']);
  }

  $req = 'SELECT * FROM article where id in (';
  foreach ($jsonList as $key => $value) {
      $req = $req.' ' . $value['id'] . ',';
  }
  $req = rtrim($req, ",") . ')';
  $res = $bdd->query($req);

  $totalGlobal = 0;
  $TotalHT = 0;
  $TotalTVA = 0; 
  $TotalRemise = 0;

  $resList = $res->fetchAll();

  if( count($jsonList) > 0) {
    foreach ($jsonList as $key => $jsonElem){
        $j = 0;
      foreach ($resList as $key => $value) {
          if($resList[$key]['id'] == $jsonElem['id']){
          $j=$key;
        }
      }
          $prixRemise = floatval($resList[$j]['prixHT']);
          $remiseVal = floatval($jsonElem['remise']);

          $TVA = 1 + (floatval($resList[$j]['tva']))/100;

          if($remiseVal > 0){
            if(strpos($jsonElem['remise'], '%')){
              if($jsonElem['prixArbitraire'] > 0) { // Cas  % ET Prix Arbitraire

                $prixRemise = floatval($jsonElem['prixArbitraire']) * (1 - ($remiseVal/100));
              } else { // Cas % UNIQUEMENT

                $prixRemise = floatval($prixRemise) * (1 - ($remiseVal/100));
              }
            }
            else {

              
              $HT = floatval($resList[$j]['prixHT']);
              $TTC = floatval($resList[$j]['prixTTC']);
              $Q = $jsonElem['quantite'];
              $remiseValHT = $remiseVal / ($TVA * 100) * 100;
              // La remise € est renseigné en TTC dans UI, il faut donc la passer en HT pour le calcule de remise

              if($jsonElem['prixArbitraire'] > 0) { // Cas  € ET Prix Arbitraire
                $prixRemise = (floatval($jsonElem['prixArbitraire']) - $remiseValHT);

              }
              else { // Cas € UNIQUEMENT
                $prixRemise = (floatval($resList[$j]['prixHT']) - $remiseValHT);
                $TotalRemise += $Q *($TTC-($TVA*($HT-$remiseValHT)));
              }
            }
          }
          else{
            if($jsonElem['prixArbitraire'] > 0) {
              $prixRemise = floatval($jsonElem['prixArbitraire']);
            }
          }
            $totalLocal = floatval ($prixRemise)*$jsonElem['quantite']*$TVA;
            $totalGlobal += $totalLocal;

          }
        }

    $listID = generateArticleList($listArticleSTR, 0); // Génère la liste associé à la facture

    $reqFactIndp = $bdd->prepare("INSERT INTO factureindependant (id, date, commentaire, listArticle, clientID, idFacture, listID) ".
                         "VALUES (:id, :date , :commentaire, :listArticle, :clientID, :idFacture, :listID)");
    $rs = $reqFactIndp->execute(array(':id' => NULL,
                              ':date' => date("Y-m-d"),
                              ':commentaire' => $commentaire,
                              ':listArticle' => '{}',
                              ':clientID' => $clientID,
                              ':idFacture' => 0,
                              ':listID' => $listID,
                             ));
    $idOfNewFact = $bdd->lastInsertId();

  $newFactureReq = $bdd->prepare("INSERT INTO facture (id, idBdsav, solde, date, montant, idFactureIndp ) ".
                       "VALUES (:id, :idBdsav, :solde, :date , :montant, :idFactureIndp)");

  $rs = $newFactureReq->execute(array(':id' => NULL, 
                            ':idBdsav' => -1,
                            ':solde' => round($totalGlobal,2,PHP_ROUND_HALF_UP),
                            ':date' => date("Y-m-d"),
                              ':montant' => round($totalGlobal,2,PHP_ROUND_HALF_UP),
                            ':idFactureIndp' => $idOfNewFact,
                           ));
  $lastId = $bdd->lastInsertId();

  $updateIDreq = $bdd->prepare("UPDATE factureindependant SET idFacture = :newIdFacture WHERE id = :idOfNewFact");

  $update = $updateIDreq ->execute(array(':newIdFacture' => $lastId,
                                         ':idOfNewFact' => $idOfNewFact
                                   ));

  return $lastId;

}

// Fonction de fix pour l'affichage du solde dans la page des factures

function updateSoldeSav($idBdsav){
  global $bdd;

  $reqGetSolde = $bdd->query("SELECT tarif, idFacture FROM bdsav WHERE num= $idBdsav");
  $getData = $reqGetSolde->fetch();

  $tarif = $getData['tarif'];
  $idFact = $getData['idFacture'];

  $updateReq = $bdd->prepare("UPDATE facture SET solde = :solde, montant = :montant WHERE id = :idFact");
  $updateResult = $updateReq->execute(array(':solde'=> $tarif,
                                            ':montant'=> $tarif,
                                            ':idFact' => $idFact ));
}

// Créer un nouveau devis
function addDevis($clientID, $commentaire, $jsonList, $tarif, $accompte, $methode){
  global $bdd;

  if($accompte == ''){
    $accompte = 0;
  }
  $listID = generateArticleList($jsonList, 1); // Génère la liste associé au devis
  $prepAddDevis = $bdd->prepare("INSERT INTO devisIndependant (id, date, commentaire, listArticle, clientID, tarif, listID, accompte, accompteID) ".
                       "VALUES (:id, :date , :commentaire, :listArticle, :clientID, :tarif, :listID, :accompte ,:accompteID)");

  $rs = $prepAddDevis->execute(array(':id' => NULL,
                            ':date' => date("Y-m-d"),
                            ':commentaire' => $commentaire,
                            ':listArticle' => '{}',
                            ':clientID' => $clientID,
                            ':tarif' => $tarif,
                            ':listID' => $listID,
                            ':accompte' => $accompte,
                            ':accompteID' =>0
                           ));
  $idNewDevis = $bdd->lastInsertId();
  if($accompte > 0){
    $prepAccompte = $bdd->prepare("INSERT INTO reglement (idFact, idMoyen, montant, date, devisAccompteID, commentaire) VALUES (:idFact, :idMoyen, :montant, :date, :devisAccompteID, :commentaire)");
    $prepAccompte->execute(array(':idFact' => 0,
                                 ':idMoyen' => $methode,
                                 ':montant' => $accompte,
                                 ':date' => date("Y-m-d"),
                                 ':devisAccompteID' => $idNewDevis,
                                 ':commentaire' => ''));
    $idOfAccompteReg = $bdd->lastInsertId();
    $updateIdAccReq = $bdd->prepare("UPDATE devisIndependant SET accompteID = :accompteID WHERE id = :devisID");
    $updateIdAccReq->execute(array(':accompteID' => $idOfAccompteReg,
                                   ':devisID' => $idNewDevis));
  }
    return $idNewDevis;
}

// Dupliquer une facture
function duplicateFacture($factureID){
  global $bdd;

  $getFactureData = $bdd->query("SELECT * FROM facture WHERE id = ".$factureID);
  $factureData = $getFactureData->fetch();

  if($factureData['idFactureIndp'] > 0){
    $getFactureIndpData = $bdd->query("SELECT * FROM factureindependant WHERE id=".$factureData['idFactureIndp']);
    $factureIndpData = $getFactureIndpData->fetch();

    $jsonList = getListById($factureIndpData['listID']);
    $result = addFactureIndependant($factureIndpData['clientID'], $factureIndpData['commentaire'], $jsonList);
    return [$result, $factureIndpData['clientID']];
  }
}

// Dupliquer un devis
function duplicateDevis($devisID){
  global $bdd;

  $getDevisData = $bdd->query('SELECT * FROM devisIndependant WHERE id =' . $devisID);
  $devisData = $getDevisData->fetch();

  $jsonList = getListById($devisData['listID']);
  $result = addDevis($devisData['clientID'], $devisData['commentaire'], $jsonList, $devisData['tarif'], 0, 0);

  if ($result) return $result;
  return false;
}

function exportFactureToDevis($factureID){
  global $bdd;

  $getFactureData = $bdd->query("SELECT * FROM facture WHERE id = ".$factureID);
  $factureData = $getFactureData->fetch();

  if($factureData['idFactureIndp'] > 0){
    $getFactureIndpData = $bdd->query("SELECT * FROM factureindependant WHERE id=".$factureData['idFactureIndp']);
    $factureIndpData = $getFactureIndpData->fetch();

    $jsonList = getListById($factureIndpData['listID']);
    $result = addDevis($factureIndpData['clientID'], $factureIndpData['commentaire'], $jsonList, $factureData['montant'], 0,0);
    return [$result, $factureIndpData['clientID']];
  }
}
function add_methodeReglement($methode){
  global $bdd;

  $sth3 = $bdd->prepare("INSERT INTO moyendepaiement (moyen) VALUES (:moyen)");
  $rs3 = $sth3 ->execute(array(':moyen' => $methode
                              ));
    if ($rs3) return $bdd->lastInsertId();
    return false;
}

function modifierReglementById($idReg, $newMontantReg, $newIdMethode , $commentaire ){
  global $bdd;

  // suprression des sauts de lignes dans le commentaire
  $commentaire = preg_replace( "/\r|\n/", " ", $commentaire );
  $sth = $bdd->prepare("UPDATE reglement SET idMoyen = :newMoyen, montant = :newMontant, commentaire = :commentaire WHERE id = :idReg");

  $rs = $sth ->execute(array(':newMoyen' => $newIdMethode,
                               ':newMontant' => $newMontantReg,
                               ':idReg' => $idReg,
                               ':commentaire' => $commentaire
                              ));

  $getRegInfo = $bdd->query("SELECT * FROM reglement WHERE id = $idReg");
  $regInfo = $getRegInfo->fetch();


  if($regInfo['idFact'] > 0){
    $idFacture = $regInfo['idFact'];

    $listReglementReq = $bdd->query("SELECT * FROM reglement WHERE idFact = $idFacture");
    $listReg = $listReglementReq->fetchAll();

    $montantInitReq = $bdd->query("SELECT montant FROM facture WHERE id = $idFacture");
    $montantInit = $montantInitReq->fetch();

    $sum = 0;
    foreach ($listReg as $row => $reg) {
      $sum += floatval($reg['montant']);
    }

    $montantFinal = floatval($montantInit['montant']) - $sum;
    $updateFactureReq = $bdd->query("UPDATE facture SET solde = $montantFinal WHERE id = $idFacture");
  }
  else if($regInfo['devisAccompteID'] > 0){
    $idDevis = $regInfo['devisAccompteID'];

    $listReglementReq = $bdd->query("SELECT * FROM reglement WHERE devisAccompteID = $idDevis");
    $listReg = $listReglementReq->fetchAll();

    $sum = 0;
    foreach ($listReg as $row => $reg) {
      $sum += floatval($reg['montant']);
    }

    $updateFactureReq = $bdd->query("UPDATE devisindependant SET accompte = $sum WHERE id = $idDevis");
  }

else if($regInfo['idBonCmd'] > 0){
    $idCmd = $regInfo['idBonCmd'];

    $listReglementReq = $bdd->query("SELECT * FROM reglement WHERE idBonCmd = $idCmd");
    $listReg = $listReglementReq->fetchAll();

    $sum = 0;
    foreach ($listReg as $row => $reg) {
      $sum += floatval($reg['montant']);
    }

    $updateFactureReq = $bdd->query("UPDATE commande SET accompte = $sum WHERE id = $idCmd");
  }

    if ($rs) return 'Succès de la modification du réglement n°'. $idReg .'.';
    return false;
}


function generateArticleList ($jsonList, $isDevis){

  global $bdd;

  $jsonList = json_decode($jsonList,true);
  $req = 'SELECT * FROM article where id in (';
  foreach ($jsonList as $key => $value) {
      $req = $req.' ' . $value['id'] . ',';
  }
  $req = rtrim($req, ",") . ')';
  $res = $bdd->query($req);

 $listIDreq = $bdd->prepare("INSERT INTO listlinker (id) VALUES (:id)");
 $listIDquery = $listIDreq->execute(array(':id' => NULL));

 $listID = $bdd->lastInsertId();


  if( count($jsonList) > 0) {
    $queryString = 'INSERT INTO listarticletable (idArticle, baseHT, quantite,remise, commentaire, prixArbitraire, linkID, devis, baseTVA, baseTTC, baseAchat) VALUES ';

    //Will contain SQL snippets.
    $rowsSQL = array();
 
    //Will contain the values that we need to bind.
    $toBind = array();
 
    while ($donnees = $res->fetch()){
      $j = 0;
      foreach ($jsonList as $arrayIndex => $row) {
          if($jsonList[$arrayIndex]['id'] == $donnees['id']){
            $j=$arrayIndex;

            $params = array();
            
            $toBind[':idArticle'.$arrayIndex] = $donnees['id'];
            $params[] = ':idArticle'.$arrayIndex;

            $toBind[':baseHT'.$arrayIndex] = $donnees['prixHT'];
            $params[] = ':baseHT'.$arrayIndex;

            $toBind[':quantite'.$arrayIndex] = $row['quantite'];
            $params[] = ':quantite'.$arrayIndex;

            $toBind[':remise'.$arrayIndex] = $row['remise'];
            $params[] = ':remise'.$arrayIndex;

            $toBind[':commentaire'.$arrayIndex] = $row['commentaire'];
            $params[] = ':commentaire'.$arrayIndex;

            $toBind[':prixArbitraire'.$arrayIndex] = $row['prixArbitraire'];
            $params[] = ':prixArbitraire'.$arrayIndex;

            $toBind[':linkID'.$arrayIndex] = $listID;
            $params[] = ':linkID'.$arrayIndex;

            $toBind[':devis'.$arrayIndex] = $isDevis;
            $params[] = ':devis'.$arrayIndex;

            $toBind[':baseTVA'.$arrayIndex] = $donnees['tva'];
            $params[] = ':baseTVA'.$arrayIndex;

            $toBind[':baseTTC'.$arrayIndex] = $donnees['prixTTC'];
            $params[] = ':baseTTC'.$arrayIndex;

            $toBind[':baseAchat'.$arrayIndex] = $donnees['prixAchat'];
            $params[] = ':baseAchat'.$arrayIndex;

            $rowsSQL[] = "(" . implode(", ", $params) . ")";
        }
      }
    }
    $queryString = $queryString . implode(", ", $rowsSQL);

    //Prepare our PDO statement.
    $pdoStatement = $bdd->prepare($queryString);

    //Bind our values.
    foreach($toBind as $param => $val){
        $pdoStatement->bindValue($param, $val);
    }

    $insertResult = $pdoStatement->execute();

  }

  return $listID;
}

function generateFactureFromPEC ($jsonList, $isDevis){

  global $bdd;

  $jsonList = json_decode($jsonList,true);

  $listIDreq = $bdd->prepare("INSERT INTO listlinker (id) VALUES (:id)");
  $listIDquery = $listIDreq->execute(array(':id' => NULL));

  $listID = $bdd->lastInsertId();


  if( count($jsonList) > 0) {
    $queryString = 'INSERT INTO listarticletable (idArticle, baseHT, quantite,remise, commentaire, prixArbitraire, linkID, devis, baseTVA, baseTTC, baseAchat) VALUES ';

    //Will contain SQL snippets.
    $rowsSQL = array();
 
    //Will contain the values that we need to bind.
    $toBind = array();
 

    foreach ($jsonList as $arrayIndex => $row) {

      $params = array();
      
      $toBind[':idArticle'.$arrayIndex] = $row['id'];
      $params[] = ':idArticle'.$arrayIndex;

      $toBind[':baseHT'.$arrayIndex] = $row['baseHT'];
      $params[] = ':baseHT'.$arrayIndex;

      $toBind[':quantite'.$arrayIndex] = $row['quantite'];
      $params[] = ':quantite'.$arrayIndex;

      $toBind[':remise'.$arrayIndex] = $row['remise'];
      $params[] = ':remise'.$arrayIndex;

      $toBind[':commentaire'.$arrayIndex] = $row['commentaire'];
      $params[] = ':commentaire'.$arrayIndex;

      $toBind[':prixArbitraire'.$arrayIndex] = $row['prixArbitraire'];
      $params[] = ':prixArbitraire'.$arrayIndex;

      $toBind[':linkID'.$arrayIndex] = $listID;
      $params[] = ':linkID'.$arrayIndex;

      $toBind[':devis'.$arrayIndex] = $isDevis;
      $params[] = ':devis'.$arrayIndex;

      $toBind[':baseTVA'.$arrayIndex] = $row['baseTVA'];
      $params[] = ':baseTVA'.$arrayIndex;

      $toBind[':baseTTC'.$arrayIndex] = $row['baseTTC'];
      $params[] = ':baseTTC'.$arrayIndex;

      $toBind[':baseAchat'.$arrayIndex] = $row['baseAchat'];
      $params[] = ':baseAchat'.$arrayIndex;

      $rowsSQL[] = "(" . implode(", ", $params) . ")";
      
    }
    $queryString = $queryString . implode(", ", $rowsSQL);

    //Prepare our PDO statement.
    $pdoStatement = $bdd->prepare($queryString);

    //Bind our values.
    foreach($toBind as $param => $val){
        $pdoStatement->bindValue($param, $val);
    }

    $insertResult = $pdoStatement->execute();

  }

  return $listID;
}


function transfertDevisToFacture($clientID, $commentaire, $jsonList, $tarif, $devisID) {
  global $bdd;

  $jsonList = json_decode($jsonList,true);
  $req = 'SELECT * FROM article where id in (';
  foreach ($jsonList as $key => $value) {
      $req = $req.' ' . $value['id'] . ',';
  }
  $req = rtrim($req, ",") . ')';
  $res = $bdd->query($req);


  // $listID = generateArticleList($listArticleSTR, 0); // Génère la liste associé à la facture

  // Generation de la liste d'article pour une facture : 

     $listIDreq = $bdd->prepare("INSERT INTO listlinker (id) VALUES (:id)");
     $listIDquery = $listIDreq->execute(array(':id' => NULL));
     $listID = $bdd->lastInsertId(); // ID DE LA LISTE DE CETTE FACTURE


      if( count($jsonList) > 0) {
        $queryString = 'INSERT INTO listarticletable (idArticle, baseHT, quantite,remise, commentaire, prixArbitraire, linkID, devis, baseTVA, baseTTC, baseAchat) VALUES ';

        //Will contain SQL snippets.
        $rowsSQL = array();
     
        //Will contain the values that we need to bind.
        $toBind = array();
     
        while ($donnees = $res->fetch()){
          $j = 0;
          foreach ($jsonList as $arrayIndex => $row) {
              if($jsonList[$arrayIndex]['id'] == $donnees['id']){
                $j=$arrayIndex;

                $params = array();
                
                $toBind[':idArticle'.$arrayIndex] = $donnees['id'];
                $params[] = ':idArticle'.$arrayIndex;

                $toBind[':baseHT'.$arrayIndex] = $row['baseHT'];
                $params[] = ':baseHT'.$arrayIndex;

                $toBind[':quantite'.$arrayIndex] = $row['quantite'];
                $params[] = ':quantite'.$arrayIndex;

                $toBind[':remise'.$arrayIndex] = $row['remise'];
                $params[] = ':remise'.$arrayIndex;

                $toBind[':commentaire'.$arrayIndex] = $row['commentaire'];
                $params[] = ':commentaire'.$arrayIndex;

                $toBind[':prixArbitraire'.$arrayIndex] = $row['prixArbitraire'];
                $params[] = ':prixArbitraire'.$arrayIndex;

                $toBind[':linkID'.$arrayIndex] = $listID;
                $params[] = ':linkID'.$arrayIndex;

                $toBind[':devis'.$arrayIndex] = 0;
                $params[] = ':devis'.$arrayIndex;

                $toBind[':baseTVA'.$arrayIndex] = $row['baseTVA'];
                $params[] = ':baseTVA'.$arrayIndex;

                $toBind[':baseTTC'.$arrayIndex] = $row['baseTTC'];
                $params[] = ':baseTTC'.$arrayIndex;

                $toBind[':baseAchat'.$arrayIndex] = $row['baseAchat'];
                $params[] = ':baseAchat'.$arrayIndex;

                $rowsSQL[] = "(" . implode(", ", $params) . ")";
            }
          }
        }
        $queryString = $queryString . implode(", ", $rowsSQL);

        //Prepare our PDO statement.
        $pdoStatement = $bdd->prepare($queryString);

        //Bind our values.
        foreach($toBind as $param => $val){
            $pdoStatement->bindValue($param, $val);
        }

        $insertResult = $pdoStatement->execute();

      }

  // Fin de la génération de la liste d'article pour facture

    $reqFactIndp = $bdd->prepare("INSERT INTO factureindependant (id, date, commentaire, listArticle, clientID, devis, idFacture, listID) ".
                         "VALUES (:id, :date , :commentaire, :listArticle, :clientID, :devisID, :idFacture, :listID)");
    $rs = $reqFactIndp->execute(array(':id' => NULL,
                              ':date' => date("Y-m-d"),
                              ':commentaire' => $commentaire,
                              ':listArticle' => '{}',
                              ':clientID' => $clientID,
                              ':devisID' => $devisID,
                              ':idFacture' => 0,
                              ':listID' => $listID,
                             ));
  $idOfNewFact = $bdd->lastInsertId();

  $newFactureReq = $bdd->prepare("INSERT INTO facture (id, idBdsav, solde, date, montant, idFactureIndp ) ".
                       "VALUES (:id, :idBdsav, :solde, :date , :montant, :idFactureIndp)");

  $devisDataReq = $bdd->query("SELECT * FROM devisIndependant WHERE id=".$devisID);
  $devisData = $devisDataReq->fetch();

  $solde = floatval($tarif) -floatval($devisData['accompte']);

  $rs = $newFactureReq->execute(array(':id' => NULL, 
                            ':idBdsav' => -1,
                            ':solde' => round($solde,2,PHP_ROUND_HALF_UP),
                            ':date' => date("Y-m-d"),
                            ':montant' => round($tarif,2,PHP_ROUND_HALF_UP),
                            ':idFactureIndp' => $idOfNewFact,
                           ));

  $lastId = $bdd->lastInsertId();

  // Mise a jour du champs factureId des accomptes

  if ($devisData['accompte']>0){
    $getAllAcc = $bdd->query("SELECT * FROM reglement WHERE devisAccompteID = $devisID");
    $allAcc = $getAllAcc->fetchAll();
    foreach ($allAcc as $key => $accData) {
      $updateAccompteReg = $bdd->prepare("UPDATE reglement SET idFact = :idFact WHERE id = :id");
      $updateAccompteReg->execute(array(':idFact' => $lastId, 
                                  ':id' => $accData['id']));
    }
  }

  // update de l'id de la facture sur les champs de la facture indépendante
  $updateIDreq = $bdd->prepare("UPDATE factureindependant SET idFacture = :newIdFacture WHERE id = :idOfNewFact");

  $update = $updateIDreq ->execute(array(':newIdFacture' => $lastId,
                                         ':idOfNewFact' => $idOfNewFact
                                   ));

  $updateStateOfDevisReq = $bdd->prepare("UPDATE devisindependant SET factureID = :factureID WHERE id = :id");
  $updateStateOfDevisReq->execute(array(':factureID'=> $lastId,
                                        ':id'=>$devisID));
    return $lastId;

}

function changeArticleList($jsonList, $listID, $isDevis) {

  global $bdd;

  $removeOldListReq = $bdd->prepare("DELETE FROM listarticletable WHERE linkID = :listID");
  $rs = $removeOldListReq->execute(array(':listID' => $listID));

  $jsonList = json_decode($jsonList,true);
  if(count($jsonList) == 0 ) {
    return '{}';
  }
  $req = 'SELECT * FROM article where id in (';
  foreach ($jsonList as $key => $value) {
      $req = $req.' ' . $value['id'] . ',';
  }
  $req = rtrim($req, ",") . ')';
  $res = $bdd->query($req);

  if( count($jsonList) > 0) {
    $queryString = 'INSERT INTO listarticletable (idArticle, baseHT, quantite,remise, commentaire, prixArbitraire, linkID, devis, baseTVA, baseTTC, baseAchat) VALUES ';

    //Will contain SQL snippets.
    $rowsSQL = array();
 
    //Will contain the values that we need to bind.
    $toBind = array();
 
    while ($donnees = $res->fetch()){
      $j = 0;
      foreach ($jsonList as $arrayIndex => $row) {
          if($jsonList[$arrayIndex]['id'] == $donnees['id']){
            $j=intval($arrayIndex);
            $params = array();
            $toBind[':idArticle'.$arrayIndex] = $donnees['id'];
            $params[] = ':idArticle'.$arrayIndex;

            $toBind[':baseHT'.$arrayIndex] = $row['baseHT'];
            $params[] = ':baseHT'.$arrayIndex;

            $toBind[':quantite'.$arrayIndex] = $row['quantite'];
            $params[] = ':quantite'.$arrayIndex;

            $toBind[':remise'.$arrayIndex] = $row['remise'];
            $params[] = ':remise'.$arrayIndex;

            $toBind[':commentaire'.$arrayIndex] = $row['commentaire'];
            $params[] = ':commentaire'.$arrayIndex;

            $toBind[':prixArbitraire'.$arrayIndex] = $row['prixArbitraire'];
            $params[] = ':prixArbitraire'.$arrayIndex;

            $toBind[':linkID'.$arrayIndex] = $listID;
            $params[] = ':linkID'.$arrayIndex;

            $toBind[':devis'.$arrayIndex] = $isDevis;
            $params[] = ':devis'.$arrayIndex;

            $toBind[':baseTVA'.$arrayIndex] = $row['baseTVA'];
            $params[] = ':baseTVA'.$arrayIndex;

            $toBind[':baseTTC'.$arrayIndex] = $row['baseTTC'];
            $params[] = ':baseTTC'.$arrayIndex;

            $toBind[':baseAchat'.$arrayIndex] = $row['baseAchat'];
            $params[] = ':baseAchat'.$arrayIndex;

            $rowsSQL[] = "(" . implode(", ", $params) . ")";
        }
      }
    }
    $queryString = $queryString . implode(", ", $rowsSQL);

    //Prepare our PDO statement.
    $pdoStatement = $bdd->prepare($queryString);

    //Bind our values.
    foreach($toBind as $param => $val){
        $pdoStatement->bindValue($param, $val);
    }
    $insertResult = $pdoStatement->execute();
  }
}

function getListById($listID){
  global $bdd;

  $getReq = $bdd->query("SELECT idArticle as id, baseHT, remise, quantite, commentaire, prixArbitraire, baseTVA, baseTTC, baseAchat FROM listarticletable WHERE linkID = $listID");
  // $result = $getReq->fetchAll(PDO::FETCH_ASSOC);
  $jsonStr = '';

  $data =  new stdClass;
  $i = 0;
  while ($row= $getReq->fetch(PDO::FETCH_ASSOC)) {
    $data->{$i} = $row;
    $i++;
  }
  return json_encode($data);

}


// Fournisseur : 

function addFournisseur($societe,$tel,$adresse,$cp,$ville,$email){
  global $bdd;

  $setF = $bdd->prepare("INSERT INTO fournisseur (societe, tel, adresse, cp, ville, email, soldeTotal) VALUES (:societe, :tel, :adresse, :cp, :ville, :email, :soldeTotal)");

  $result = $setF->execute(array(':societe' => $societe,
                                  ':tel' => $tel,
                                  ':adresse' => $adresse,
                                  ':cp' => $cp,
                                  ':ville' => $ville,
                                  ':email'=> $email,
                                  ':soldeTotal' => 0));
  return $bdd->lastInsertId();
}

function modifFournisseur($id,$societe,$tel,$adresse,$cp,$ville,$email ){
  global $bdd;

  $updateReq = $bdd->prepare("UPDATE fournisseur SET societe = :societe, tel = :tel, adresse = :adresse, cp = :cp, ville = :ville, email = :email WHERE id = :id ");
  $result = $updateReq->execute(array(':societe' => $societe,
                                  ':tel' => $tel,
                                  ':adresse' => $adresse,
                                  ':cp' => $cp,
                                  ':ville' => $ville,
                                  ':email'=> $email,
                                  ':id' => $id));

  return $societe;
}

// Update des prix lors de la facture d'achat d'un article.

function updatePrice($id, $prixAchat, $prixHT){
  global $bdd;

  $prixAchat = floatval($prixAchat);
  $prixHT = floatval($prixHT);

  $getArticleData = $bdd->query('SELECT tva FROM article WHERE id ='.$id);
  $tva = $getArticleData->fetch()['tva'];

  $TTCu = floatval($prixHT *(1+ $tva/100));
  $margeN = $prixHT - $prixAchat;
  if($prixAchat == 0){
    $margeP = 100;
  } else {
    $margeP = 100 * ( ($prixHT - $prixAchat) / $prixAchat );
  }

  $updateReq = $bdd->prepare("UPDATE article SET prixAchat = :prixAchat, prixHT = :prixHT, margePourcent = :margePourcent, margeNum = :margeNum, prixTTC = :prixTTC WHERE id = :id ");
  $result = $updateReq->execute(array(':prixAchat' => round($prixAchat,2,PHP_ROUND_HALF_UP),
                                      ':prixHT' => round($prixHT,2,PHP_ROUND_HALF_UP),
                                      ':margePourcent' => round($margeP,2,PHP_ROUND_HALF_UP),
                                      ':margeNum' => round($margeN,2,PHP_ROUND_HALF_UP),
                                      ':prixTTC' => round($TTCu,2,PHP_ROUND_HALF_UP),
                                      ':id' => $id));


}

function entreArticleViaAchat($idGestion,  $quantiteGestion ){
    global $bdd;

    $hist = $bdd->prepare("INSERT INTO historique (date, article, quantite, entre, factureAchatID) VALUES (:date,  :article , :quantite, :entre, :factureAchatID )");
    $exHist = $hist->execute(array(':date' => date("Y-m-d"), 
                                  ':article' => $idGestion , 
                                  ':quantite' => $quantiteGestion , 
                                  ':entre' => 1,
                                  ':factureAchatID' => 1
                                  ));
    $stockReq = $bdd->query('SELECT quantite FROM article WHERE id ='. $idGestion );
    $temp = $stockReq->fetch();

    $newStock = $temp['quantite'] + $quantiteGestion;


    $sth = $bdd->prepare("UPDATE article SET quantite = :newStock WHERE id = :id");
    $gs = $sth->execute(array(':id' => $idGestion, 
                              ':newStock' => $newStock 
                             ));
    if ($gs) return $idGestion;
    return false; 
}

// Fonction des factures d'achat -> Les articles sont ajoutés au stock!
function addFactureAchat($societeID, $commentaire, $jsonList){
  global $bdd;

  $listArticleSTR = $jsonList;

  $jsonList = json_decode($jsonList,true);

  //Entrée d'articles en stock
  foreach ($jsonList as $key => $value) {
      updatePrice($value['id'], $value['Achat'],$value['HT']);
      entreArticleViaAchat($value['id'],$value['quantite']); // les entreés portent le tag '1' dans le champ factureAchatID, pour être modif après création de la facture
  }

  $totalGlobal = 0;
  foreach ($jsonList as $key => $value) {
    $totalGlobal += floatval($value['quantite'])*floatval($value['Achat']);
  }

    $listID = generateArticleList($listArticleSTR, 2); // Génère la liste associé à la facture

    $reqCreateAchat = $bdd->prepare("INSERT INTO factureachat (id, date, commentaire, societeID, solde, montant, listID) ".
                         "VALUES (:id, :date , :commentaire, :societeID, :solde, :montant, :listID)");
    $rs = $reqCreateAchat->execute(array(':id' => NULL,
                              ':date' => date("Y-m-d"),
                              ':commentaire' => $commentaire,
                              ':societeID' => $societeID,
                              ':solde' => round($totalGlobal,2,PHP_ROUND_HALF_UP),
                              ':montant' => round($totalGlobal,2,PHP_ROUND_HALF_UP),
                              ':listID' => $listID
                             ));
  $newFactID = $bdd->lastInsertId();

  $getFounisseurData = $bdd->query("SELECT * FROM fournisseur WHERE id = '$societeID'");
  $fournisseurData = $getFounisseurData->fetch();

  $updateSoldeTot = $bdd->prepare("UPDATE fournisseur SET soldeTotal = :soldeTotal WHERE id = :id ");
  $updateSoldeTot->execute(array(':soldeTotal' => round($fournisseurData['soldeTotal'] + $totalGlobal, 2, PHP_ROUND_HALF_UP),
                                 ':id' => $societeID ));

  $updateEntreArticleID = $bdd->prepare("UPDATE historique SET factureAchatID = :factureID WHERE factureAchatID = 1");
  $updateEntreArticleID->execute(array(':factureID'=> $newFactID));

  return $newFactID;
}

function reglerFactureAchat($method, $montant, $id, $commentaire){
  global $bdd;

  $solReq = $bdd->query('SELECT solde, societeID FROM factureachat WHERE id =' . $id);
  $factureData = $solReq->fetch();

  //Supprime les sauts de lignes dans le commentaire
  $commentaire = preg_replace( "/\r|\n/", " ", $commentaire );


  $sth = $bdd->prepare("INSERT INTO reglement (id, idFact, idMoyen, montant, date, commentaire, idFactureAchat) VALUES (NULL, :idFact,  :idMoyen , :montant, :date, :commentaire, :idFactureAchat)");

  $rs = $sth->execute(array(':idFact' => -1, 
                            ':idMoyen' => $method,
                            ':montant' => $montant,
                            ':date' => date("Y-m-d"),
                            ':commentaire' => $commentaire,
                            ':idFactureAchat' => $id
                           ));

  $update = $bdd->prepare("UPDATE factureachat SET solde = :newSolde WHERE id = :id");
  $val= $factureData['solde'] - $montant;
  $gs = $update->execute(array(':id' => $id, 
                               ':newSolde' => $val 
                         ));

  $updateFournisseur = $bdd->prepare("UPDATE fournisseur SET soldeTotal = ROUND(soldeTotal - :reglement,2) WHERE id = :id");
  $updateFournisseur->execute(array(':reglement' => $montant,
                                    ':id' => $factureData['societeID']));


    if ($rs) return $montant . '€ à bien été déduit de la facture d\'achat n°'.$id;
    return false;
}

function modifFactureAchat($jsonArticle, $factureID, $montant, $soldeDu){
  global $bdd;

  $getData = $bdd->query('SELECT * FROM factureachat WHERE id = '.$factureID);
  $factureData = $getData->fetch();

  $resetSoldeOnFournisseur = $bdd->prepare("UPDATE fournisseur SET soldeTotal = round(soldeTotal - :oldSolde, 2)  WHERE id = :id");
  $resetSoldeOnFournisseur->execute(array(':oldSolde' => $factureData['solde'],
                                          ':id' => $factureData['societeID']));

  $jsonList = json_decode($jsonArticle,true);

  foreach ($jsonList as $key => $value) {
    updatePrice($value['id'], $value['Achat'], $value['HT']);
  }
  changerEntreArticle($jsonList, $factureID);
  changeArticleList($jsonArticle, $factureData['listID'], 2);

  $updateFacture = $bdd->prepare('UPDATE factureachat SET solde = :solde , montant = :montant WHERE id = :id');
  $res = $updateFacture->execute(array(':solde' => $soldeDu,
                                       ':montant' => $montant,
                                       ':id'=>$factureID));

  $updateSoldeFournisseur = $bdd->prepare('UPDATE fournisseur SET soldeTotal = round(soldeTotal + :newSolde,2) WHERE id = :id');
  $updateSoldeFournisseur->execute(array(':newSolde' => $soldeDu,
                                         ':id' => $factureData['societeID']));

  if($res) return $factureID;

  return false;
}


function changerEntreArticle($jsonArticle, $factureID){
  global $bdd;

  $getArticleEntre = $bdd->query("SELECT * FROM historique WHERE factureAchatID = ". $factureID);
  $listArticle = $getArticleEntre->fetchAll();

  $dateOfEntre = $listArticle[0]['date'];

  foreach ($listArticle as $key => $value) {
    $removeQuantityFromStock = $bdd->prepare('UPDATE article SET quantite = quantite - :quantite WHERE id = :id');
    $removeQuantityFromStock->execute(array(':quantite' => intVal($value['quantite']),
                                            ':id'=>$value['article']));
  }


  $deleteHistorique = $bdd->prepare('DELETE FROM historique WHERE factureAchatID = :factureAchatID');
  $deleteHistorique->execute(array(':factureAchatID' => $factureID));

  foreach ($jsonArticle as $key => $value2) {
    $hist = $bdd->prepare("INSERT INTO historique (date, article, quantite, entre, factureAchatID) VALUES (:date, :article , :quantite, :entre, :factureAchatID )");
    $exHist = $hist->execute(array(':date' => $dateOfEntre,
                                  ':article' => $value2['id'] , 
                                  ':quantite' => $value2['quantite'] , 
                                  ':entre' => 1,
                                  ':factureAchatID' => $factureID
                                  ));
    $addQuantityStock = $bdd->prepare('UPDATE article SET quantite = quantite + :quantite WHERE id = :id');
    $addQuantityStock->execute(array(':quantite' => $value2['quantite'],
                                            ':id'=>$value2['id']));
  }

}

// Modif reglement d'un achat

function modifReglementAchatByID($idReg, $newMontantReg, $newIdMethode , $commentaire ){
  global $bdd;

  // suprression des sauts de lignes dans le commentaire
  $commentaire = preg_replace( "/\r|\n/", " ", $commentaire );
  
  $regDataReq = $bdd->query("SELECT * FROM reglement WHERE id = $idReg");

  $regData = $regDataReq->fetch();
  $idFacture = $regData['idFactureAchat'];
  $oldMontant = $regData['montant'];
  $getSocieteID = $bdd->query('SELECT societeID FROM factureachat WHERE id = '.$idFacture);

  $societeID = $getSocieteID->fetch()['societeID'];

  $sth = $bdd->prepare("UPDATE reglement SET idMoyen = :newMoyen, montant = :newMontant, commentaire = :commentaire WHERE id = :idReg");

  $rs = $sth ->execute(array(':newMoyen' => $newIdMethode,
                               ':newMontant' => $newMontantReg,
                               ':idReg' => $idReg,
                               ':commentaire' => $commentaire
                              ));

  $listReglementReq = $bdd->query("SELECT * FROM reglement WHERE idFactureAchat = $idFacture");
  $listReg = $listReglementReq->fetchAll();

  $sum = 0;
  foreach ($listReg as $row => $reg) {
    $sum += floatval($reg['montant']);
  }

  $updateFactureReq = $bdd->prepare("UPDATE factureachat SET solde = round(montant - :montantFinal,2) WHERE id = $idFacture");
  $updateFactureReq->execute(array(':montantFinal'=>$sum));

  $updateSoldeFournisseur = $bdd->prepare('UPDATE fournisseur SET soldeTotal = soldeTotal + :oldMontant - :newMontant WHERE id = :societeID');
  $updateSoldeFournisseur->execute(array(':oldMontant'=> $oldMontant,
                                        ':newMontant' => $newMontantReg,
                                          ':societeID' => $societeID));
  
    if ($rs) return 'Succès de la modification du réglement n°'. $idReg .'.';
    return false;
}

// Créer un nouveau bon de commande
function addCommande($clientID, $commentaire, $jsonList, $tarif, $accompte, $methode, $status){
  global $bdd;

  if($accompte == ''){
    $accompte = 0;
  }

  $listID = generateArticleList($jsonList, 3); // Génère la liste associé au devis
  $prepAddCommande = $bdd->prepare("INSERT INTO commande (id, clientID, listID, accompte,  tarif, commentaire, status, dateCreation) ".
                       "VALUES (:id, :clientID, :listID, :accompte,  :tarif, :commentaire, :status, :dateCreation)");

  $rs = $prepAddCommande->execute(array(':id' => NULL,
                            ':clientID' => $clientID,
                            ':listID' => $listID,
                            ':accompte' => $accompte,
                            ':tarif' => $tarif,
                            ':commentaire' => $commentaire,
                            ':status' => $status,
                            ':dateCreation' => date("Y-m-d")
                           ));
  $idNewCommande = $bdd->lastInsertId();
  if($accompte > 0){
    $prepAccompte = $bdd->prepare("INSERT INTO reglement (idFact, idMoyen, montant, date, idBonCmd, commentaire) VALUES (:idFact, :idMoyen, :montant, :date, :idBonCmd, :commentaire)");
    $prepAccompte->execute(array(':idFact' => 0,
                                 ':idMoyen' => $methode,
                                 ':montant' => $accompte,
                                 ':date' => date("Y-m-d"),
                                 ':idBonCmd' => $idNewCommande,
                                 ':commentaire' => ''));
    $idOfAccompteReg = $bdd->lastInsertId();
    $updateIdAccReq = $bdd->prepare("UPDATE commande SET accompteID = :accompteID WHERE id = :commandeID");
    $updateIdAccReq->execute(array(':accompteID' => $idOfAccompteReg,
                                   ':commandeID' => $idNewCommande));
  }
    return $idNewCommande;
}

function validCommand($id){
  global $bdd;

  $getCommandInfo = $bdd->query('SELECT * FROM commande WHERE id ='.$id);
  $commandInfo = $getCommandInfo->fetch();

  //Met a jour le status de la commande
  if(is_null($commandInfo['dateCommande'])){
    $commandeDateUpd = $bdd->prepare('UPDATE commande SET dateCommande = :date, status = :status WHERE id = :id');
    $commandeDateUpd->execute(array(':date'=> date("Y-m-d"),
                                    ':status' => 2,
                                    ':id'=>$id ));
    $date = date("Y-m-d");
  }
  else {
    $commandeUpdate = $bdd->prepare('UPDATE commande SET status = :status WHERE id = :id');
    $commandeUpdate->execute(array(':status'=>2,
                                   ':id' => $id));

    $date = $commandInfo['dateCommande'];
  }


  return $id;

}

function modifCommentaireCmd($id, $commentaire){
  global $bdd;

  $updateCommentReq = $bdd->prepare('UPDATE commande SET commentaire = :commentaire WHERE id = :id');
  $updateCommentReq->execute(array(':commentaire'=>$commentaire,
                                  ':id' => $id));
  return $id;
}


function addAccompteCommande($commandeID, $accompte, $methode){
  global $bdd;

  $prepAccompte = $bdd->prepare("INSERT INTO reglement (idFact, idMoyen, montant, date, devisAccompteID, commentaire, idBonCmd) VALUES (:idFact, :idMoyen, :montant, :date, :devisAccompteID, :commentaire, :idBonCmd)");
  $result = $prepAccompte->execute(array(':idFact' => 0,
                               ':idMoyen' => $methode,
                               ':montant' => $accompte,
                               ':date' => date("Y-m-d"),
                               ':devisAccompteID' => 0,
                                ':commentaire' => '',
                                ':idBonCmd'=>$commandeID));

  $getAccompteTot = $bdd->query("SELECT accompte FROM commande WHERE id = $commandeID");
  $data = $getAccompteTot->fetch();
  $accompteTot = $data['accompte'];
  $sum = $accompteTot + $accompte;

  $updateMontantAcc = $bdd->prepare("UPDATE commande SET accompte = :accompte WHERE id = :commandeID");
  $result2 = $updateMontantAcc->execute(array(':accompte'=> $sum,
                                              ':commandeID' => $commandeID));

  if($result2) return $commandeID ;
  return false;
}

function modifCommande($commentaire, $jsonArticle, $tarif, $commandeID, $status, $dateCommande){
  global $bdd;

  $idListReq = $bdd->query("SELECT listID FROM commande WHERE id = $commandeID");

  $listID = $idListReq->fetch()['listID'];
  changeArticleList($jsonArticle, $listID, 0);

  if($dateCommande == ''){

    $gth = $bdd->prepare("UPDATE commande SET tarif = :tarif, commentaire = :commentaire, status = :status WHERE id = :commandeID");
    $gs = $gth->execute(array(':commandeID' => $commandeID, 
                            ':tarif' => $tarif,
                            ':commentaire' => $commentaire,
                            ':status' => $status
                          ));
  }
  else {

    $gth = $bdd->prepare("UPDATE commande SET tarif = :tarif, commentaire = :commentaire, status = :status, dateCommande = :dateCommande WHERE id = :commandeID");
    $gs = $gth->execute(array(':commandeID' => $commandeID, 
                            ':tarif' => $tarif,
                            ':commentaire' => $commentaire,
                            ':status' => $status,
                            ':dateCommande' => $dateCommande
                          ));
  }

  if($gs) return $commandeID ;

}
function add_articleIncomplet($famille, $designation, $type){
  global $bdd;
  $getTva = $bdd->query('SELECT tva FROM famille WHERE id= '.$famille);
  $tva = $getTva->fetch()['tva'] * 100;

  $addArticleInc = $bdd->prepare('INSERT INTO article (famille, designation, quantite, type, prixAchat, prixHT, margePourcent, margeNum, tva, prixTTC, complet) VALUES (:fam, :des, :qua, :typ, :priA, :priH, :marP, :marN, :tva, :priT, :complet)');
  $result = $addArticleInc->execute(array(':fam' => $famille,
                              ':des' => $designation,
                              ':qua' => 0,
                              ':typ' => $type,
                              ':priA' => 0,
                              ':priH' => 0,
                              ':marP' => 0,
                              ':marN' => 0,
                              ':tva' => $tva,
                              ':priT' => 0,
                              ':complet' => 0
                               ));
    return $bdd->lastInsertId();
}

function getListById_Commande($listID){
  global $bdd;

  $getReq = $bdd->query("SELECT idArticle as id, baseHT, remise, quantite, commentaire, prixArbitraire, baseTVA, baseTTC, baseAchat FROM listarticletable WHERE linkID = $listID");
  $jsonStr = '';

  $data =  new stdClass;
  $i = 0;
  while ($row= $getReq->fetch(PDO::FETCH_ASSOC)) {
    if($row['baseHT'] == 0 && $row['baseAchat'] == 0){ // Ce test vérifie si l'article est incomplet dû au prix d'achat et de vente nulles.
      $row['complet'] = 0;
    }
    else {
      $row['complet'] = 1;
    }
    $data->{$i} = $row;
    $i++;
  }
  return json_encode($data);


}

function completeArticle($id,$designation,$famille,$prixAchat,$prixHT,$margePourcent,$margeNum,$TVA,$prixTTC,$quantite, $type){
  global $bdd;
  $sth4= $bdd->prepare("UPDATE article SET famille = :fam,
                                           designation = :des,
                                           quantite = :qua,
                                           type = :typ,
                                           prixAchat = :priA,
                                           prixHT = :priH,
                                           margePourcent = :marP,
                                           margeNum = :marN,
                                           tva = :tva,
                                           prixTTC = :priT,
                                           complet = 1 
                                           WHERE id = :id ");
  $rs4 = $sth4->execute(array(':fam' => $famille,
                              ':des' => $designation,
                              ':qua' => $quantite,
                              ':typ' => $type,
                              ':priA' => $prixAchat,
                              ':priH' => $prixHT,
                              ':marP' => $margePourcent,
                              ':marN' => $margeNum,
                              ':tva' => $TVA,
                              ':priT' => $prixTTC,
                              ':id' => $id
                               ));
    if ($rs4) return $id;
    return false;
}

function commandeSetDateArrive($commandeID, $date){
  global $bdd;

  $updateCommande = $bdd->prepare('UPDATE commande SET dateArrive = :dateArrive WHERE id = :id');
  $updateCommande->execute(array(':dateArrive'=> $date,
                                ':id' => $commandeID));

  return $commandeID;
}

function cancelCommande($commandeID){
  global $bdd;

  $cancelUpdate = $bdd->prepare('UPDATE commande SET status = 3 WHERE id = :id');
  $cancelUpdate->execute(array(':id'=>$commandeID));

  return $commandeID;
}

function commandeToFacture($commandID){
  global $bdd;

  $id = $commandID;
  $commandeUpdate = $bdd->prepare('UPDATE commande SET status = :status WHERE id = :id');
  $commandeUpdate->execute(array(':status'=>4,
                                 ':id' => $id));

  $getCommandInfo = $bdd->query('SELECT * FROM commande WHERE id ='.$id);
  $commandInfo = $getCommandInfo->fetch();

  $getAllAccompte = $bdd->query('SELECT * FROM reglement WHERE idBonCmd = '. $id);
  $allAccompte = $getAllAccompte->fetchAll();

  $solde = $commandInfo['tarif'];

  foreach ($allAccompte as $key => $value) {
   $solde -= $value['montant'];
  }
  //Crée une facture
  $prepAddFacture = $bdd->prepare('INSERT INTO facture (id, idBdsav, solde, date, montant, idFactureIndp, idCommande) VALUES (:id, :idbdsav, :solde, :date, :montant, :idFactureIndp, :idCommande)');
  $prepAddFacture->execute(array(':id'=> null,
                                ':idbdsav'=> -1,
                                ':solde' => $solde,
                                ':date' => date('Y-m-d'),
                                ':montant' => $commandInfo['tarif'],
                                ':idFactureIndp'=> -1,
                                ':idCommande' => $id ));
  $factureID = $bdd->lastInsertId();

  //Indique l'id de la facture sur le bon de commande
  $updateFactureOfCmd = $bdd->prepare('UPDATE commande SET factureID = :factureID WHERE id = :id');
  $updateFactureOfCmd->execute(array(':factureID'=> $factureID,
                                    ':id'=>$id));

  //Indique l'id de la facture sur les accompte réglés pour cette commande

  $updateAllAcc = $bdd->prepare('UPDATE reglement SET idFact = :factureID WHERE idBonCmd = :idBonCmd');
  $updateAllAcc->execute(array(':factureID'=>$factureID,
                              ':idBonCmd'=>$id));

  //Sortie d'article 
  $jsonList = json_decode( getListById($commandInfo['listID']) , true );
  foreach ($jsonList as $key => $value) {
    sortieArticle($value['id'], $value['quantite']);
  }

  return $factureID;
}