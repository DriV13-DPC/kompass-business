<!DOCTYPE html>
<html>
    <body>
        <?php
            require_once('./config/conx.php');

            $con = conx_bdd();

            $q = ($_GET['q']);
            $id = ($_GET['id']);

            $sql="SELECT * FROM fournisseur WHERE  id = '".$id."'" ;
            $result = $con->query($sql);
            $row = $result->fetch();
            if ($row['id'] == $id) 
            {
                echo "<div class=\"container\"><div class=\"row\">
                <strong>Société</strong> :
                ";
                echo $row['societe'] . "</div>";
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
                echo $row['ville'] . "</div>";
                echo "<div class=\"row\">
                <strong>Email</strong> :
                ";
                echo $row['email'] . "</div></div>";
            }
            else
            {
                echo "Aucun client trouvé.";
            }
        ?>
    </body>
</html>