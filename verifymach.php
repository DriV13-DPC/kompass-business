<!DOCTYPE html>
<html>
    <body>
        <?php
            require_once('./config/conx.php');

            $con = conx_bdd();

            $q = ($_GET['q']);

            $sql="SELECT * FROM machines WHERE code = '".$q."'";
            $result = $con->query($sql);
            $row = $result->fetch();
            if($row['code'] == $q)
            {
                echo "<div class=\"container\"><div class=\"row\">
                <strong>Machine</strong> :
                ";
                echo $row['marque'] . " " . $row['label'] . " " . $row['couleur'] . "</div></div>";              
            }
            else
            {
                echo "Aucune machine trouvé.";
            }
        ?>
    </body>
</html>