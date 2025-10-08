<!DOCTYPE html>
<html>
    <body>
        <?php
            require_once('./config/conx.php');

            $con = conx_bdd();

            $q = ($_GET['q']);

            $sql="SELECT * FROM clients WHERE tel = '".$q."'";
            $result = $con->query($sql);
            $row = $result->fetch();
            if ($row['tel'] == $q) 
            {
                echo "<div class=\"container\"><div class=\"row\">
                <strong>Client</strong> :
                ";
                echo $row['nom'] . " " . $row['prenom'] . "</div>";
                echo "<div class=\"row\">
                <strong>Adresse</strong> :
                ";
                echo $row['adresse'] . "</div>";
                echo "<div class=\"row\">
                <strong>Code Postal</strong> :
                ";
                echo $row['cp'] . "</div>";
                echo "<div class=\"row\">
                <strong>Ville</strong> :
                ";
                echo $row['ville'] . "</div></div>";
            }
            else
            {
                echo "Aucun client trouvé.";
            }
        ?>
    </body>
</html>