
<?php
    require_once('./../../config/conx.php');
    $bdd = conx_bdd();
    
    $segmentGet = $bdd->query("SELECT segment, COUNT(*) as number FROM `clients` GROUP BY segment");
    $segment = $segmentGet->fetchAll(PDO::FETCH_ASSOC);
    print_r(json_encode($segment));
?>