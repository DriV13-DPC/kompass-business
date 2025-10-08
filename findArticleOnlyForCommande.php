<?php
require('./model/bdd.php');
if (isset($_GET['term'])){
    $values = explode ( ' ' , $_GET['term'] ) ;
    $reqSTR = ' SELECT id, designation, quantite, prixTTC, type, prixHT, tva, prixAchat, complet FROM article WHERE';
    for($i=0; $i < count($values); $i++ ){
        $val = '\'%' . $values[$i] . '%\'';        
        $reqSTR = $reqSTR    . ' CONCAT(designation, \' \',famille, \' \',type, \' \') like ' . $val . ' ';
        if($i + 1 < count($values)){
            $reqSTR = $reqSTR . ' AND ';
        }
    }
    $return_arr = array();
       $stmt = $bdd->query($reqSTR);
    while($row = $stmt->fetch()) {
       
        if($row['type'] == 'Service'){
            $label = $row['designation'] . ' (Service) ' . number_format($row['prixTTC'], 2).'€';
        }
        else{
             $label = $row['designation'] . ' (stock: ' . $row['quantite'] .') ' . number_format($row['prixTTC'], 2).'€';
        }
        $return_arr[] =  array (
            'label' =>$label,
            'designation' => $row['designation'],
            'quantite' => $row['quantite'],
            'type' => $row['type'],
            'id' => $row['id'], 
            'prixTTC' => $row['prixTTC'],
            'prixHT' => $row['prixHT'],
            'tva' => $row['tva'],
            'prixAchat' => $row['prixAchat'],
            'complet' => $row['complet']
        );
    }
    /* Toss back results as json encoded array. */
    echo json_encode($return_arr);
}
?>