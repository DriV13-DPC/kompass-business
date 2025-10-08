<!DOCTYPE html>
<html>
    <body>
        <?php
            require_once('./config/conx.php');

            $con = conx_bdd();

            $q = ($_GET['q']);
            $id = ($_GET['id']);

            $sql="SELECT * FROM clients WHERE  numcli = '".$id."'" ;
            $result = $con->query($sql);
            $row = $result->fetch();
            if ($row['numcli'] == $id) 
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
                echo $row['ville'] . "</div>";
                echo "<div class=\"row\">
                <strong>Email</strong> :
                ";

if (!empty($client['email_cc'])) {
            // Nettoyer et formater les emails CC
            $emails_cc = explode(',', $client['email_cc']);
            $emails_cc_clean = array_map('trim', $emails_cc);
            echo '<p><strong>Email CC:</strong> ' . htmlspecialchars(implode(', ', $emails_cc_clean)) . '</p>';
        }

                echo $row['email'] . "</div>";
                echo "<div class=\"row\">
                <strong>Segment</strong> :
                ";
                echo $row['segment'] . "</div></div>";

            }
            else
            {
                echo "Aucun client trouvé.";
            }
        ?>
    </body>
</html>