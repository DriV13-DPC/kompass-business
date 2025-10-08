<?php
require('model/bdd.php');
if (isset($_GET['term'])){
    $values = explode ( ' ' , $_GET['term'] ) ;
    $reqSTR = ' SELECT tel, nom, prenom, numcli FROM clients WHERE';
    for($i=0; $i < count($values); $i++ ){
        $val = '\'%' . $values[$i] . '%\'';        
        $reqSTR = $reqSTR    . ' CONCAT(tel, \' \',nom, \' \',prenom, \' \') like ' . $val . ' '; // Nouveau 09/06/20 : La recherche prend en compte differents termes
        if($i + 1 < count($values)){
            $reqSTR = $reqSTR . ' AND ';
        }
    }
    $return_arr = array();
       $stmt = $bdd->query($reqSTR);
    while($row = $stmt->fetch()) {
        $return_arr[] =  array (
            'label' => $row['nom'] . ' ' . $row['prenom'] . ' (' . $row['tel'] .')',
            'value' => $row['nom'] . ' ' . $row['prenom'],
            'id' => $row['numcli'], // Ajout de l'id pour fix le pb de doublon de numéro
        );
    }
    /* Toss back results as json encoded array. */
    echo json_encode($return_arr);
}
?>