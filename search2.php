<?php
require('model/bdd.php');
if (isset($_GET['term'])){
    $return_arr = array();        
        $stmt = $bdd->prepare('SELECT * FROM machines WHERE code LIKE :term OR label LIKE :term OR marque LIKE :term OR couleur LIKE :term');
        $stmt->execute(array('term' => '%'.$_GET['term'].'%'));
        
        while($row = $stmt->fetch()) {
            $return_arr[] =  array (
                'label' => $row['marque'] . ' ' . $row['label'] . ' ' . $row['couleur'] . ' (' . $row['code'] .')',
                'value' => $row['code'],
            );
        }

    /* Toss back results as json encoded array. */
    echo json_encode($return_arr);
}

?>