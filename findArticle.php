<?php
require('./model/bdd.php');
if (isset($_GET['term'])){
    $values = explode ( ' ' , $_GET['term'] ) ;
    $reqSTR = ' SELECT id, designation, quantite, prixTTC,type FROM article WHERE';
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
            $label = $row['designation'] . ' (Service) ' . $row['prixTTC'].'€';
        }
        else{
             $label = $row['designation'] . ' (stock: ' . $row['quantite'] .') ' . $row['prixTTC'].'€';
        }
        $return_arr[] =  array (
            'label' => $label,
            'designation' => $row['designation'],
            'quantite' => $row['quantite'],
            'id' => $row['id'], 
            'prixTTC' => $row['prixTTC'],
            'type' => $row['type'],
        );
    }
    /* Toss back results as json encoded array. */
    echo json_encode($return_arr);
}
?>