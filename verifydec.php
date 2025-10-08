<?php
require_once('./config/conx.php');

$con = conx_bdd();

$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($id !== '') {
    $sql = "SELECT * FROM declarant WHERE dec_ID = '" . $id . "'";
    $result = $con->query($sql);
    $row = $result->fetch();
    if ($row && $row['dec_ID'] == $id) {
        echo "<div class=\"container\"><div class=\"row\">
                <strong>Declarant</strong> :
                ";
        echo $row['nom_dec'] . " " . $row['prenom_dec'] . "</div></div>";
        echo "<div class=\"container\"><div class=\"row\">
                <strong>Téléphone du déclarant</strong> :
                ";
        echo $row['tel_dec'] . "</div></div>";
    } else {
        echo "Aucun declarant trouvé.";
    }
} else {
    echo "Aucun declarant trouvé.";
}
