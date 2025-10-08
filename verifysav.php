<!DOCTYPE html>
<html>
    <body>
        <?php
            require_once('./config/conx.php');

            $con = conx_bdd();

            $q = ($_GET['q']);

            $sql="SELECT * FROM bdsav WHERE num = '".$q."'";
            $result = $con->query($sql);
            $row = $result->fetch();
            $telcli = $row['telcli'];
            $idClient = $row['numcli'];
            $codmach = $row['codmach'];
            $client = $con->query("SELECT * FROM clients WHERE numcli = '$idClient'");
            $mach = $con->query("SELECT * FROM machines WHERE code = '$codmach'");
            $rowcli = $client->fetch();
            $rowmach = $mach->fetch();
            if ($row['num'] == $q)
            {
                echo "<div class=\"container\"><div class=\"row\">
                <strong>Date de récupération</strong> :
                ";
                echo date('d/m/Y H:i', strtotime($row['daterecup'])) . "</div>" ;
                echo "<div class=\"row\">
                <strong>Client</strong> :
                ";
                echo $rowcli['nom'] . " " . $rowcli['prenom'] ."</div>";
                echo "<div class=\"row\">
                <strong>Numéro de téléphone</strong> :
                ";
                echo $rowcli['tel'] . "</div>"; 
                echo "<div class=\"row\">
                <strong>Machine</strong> :
                ";
                echo $rowmach['marque'] ." ". $rowmach['label'] ." ". $rowmach['couleur'] . "</div>";
                echo "<div class=\"row\">
                <strong>Symptome</strong> :
                ";
                echo $row['sympt'] . "</div>";
                echo "<div class=\"row\">
                <strong>Email</strong> :
                ";
                echo $rowcli['email'] . "</div></div>";
            }
            else
            {
                echo "Aucune fiche correspondante.";
            }
        ?>
    </body>
</html>