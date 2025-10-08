<!DOCTYPE html>
<html>
    <body>
        <?php
            require_once('./config/conx.php');

            $con = conx_bdd();

            $q = ($_GET['q']);

            $sql="SELECT * FROM devisindependant WHERE id = '".$q."'";
            $result = $con->query($sql);
            $row = $result->fetch();
            $idClient = $row['clientID'];
            $client = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
            $rowcli = $client->fetch();
            $telcli = $rowcli['tel'];
            if ($row['id'] == $q)
            {
                echo "<div class=\"col\" ><div class=\"row\"><strong>Date d'édition du devis</strong> : ";
                echo date('d/m/Y', strtotime($row['date'])) . "</div>" ;
                echo "<div class=\"row\"> <strong>Client</strong> : ";
                echo $rowcli['nom'] . " " . $rowcli['prenom'] ."</div>";
                echo "<div class=\"row\"><strong>Numéro de téléphone</strong> : ";
                echo $rowcli['tel'] . "</div>"; 
                echo "<div class='row'><strong>Accompte</strong> : ";
                echo $row['accompte'] . " €</div>";
                echo "<div class=\"row\"><strong>Commentaire</strong> : ";
                echo $row['commentaire'] . "</div>";
                echo "<div class=\"row\"><strong>Email</strong> : ";
                echo $rowcli['email'] . "</div></div>";
            }
            else
            {
                echo "Aucune fiche correspondante.";
            }
        ?>
    </body>
</html>