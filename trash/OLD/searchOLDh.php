<?php
require('model/bdd.php');
if (isset($_GET['term'])){
    $return_arr = array();
    $stmt = $bdd->prepare('SELECT tel, nom, prenom, numcli FROM clients WHERE tel LIKE :term OR nom LIKE :term OR prenom LIKE :term OR numcli LIKE :term');
    $stmt->execute(array('term' => '%'.$_GET['term'].'%'));
    while($row = $stmt->fetch()) {
        $return_arr[] =  array (
            'label' => $row['nom'] . ' ' . $row['prenom'] . ' (' . $row['tel'] .')',
            'value' => $row['tel'],
            'id' => $row['numcli'], // Ajout de l'id pour fix le pb de doublon de numéro
        );
    }
    /* Toss back results as json encoded array. */
    echo json_encode($return_arr);
}
?>