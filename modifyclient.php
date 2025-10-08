<!DOCTYPE html>
<html>

<head>

</head>

<body>
    <?php
            $q = ($_GET['q']);
            $nom = ($_GET['nom']);
            $prenom = ($_GET['prenom']);
            $tel = ($_GET['tel']);
            $ad = ($_GET['ad']);
            $cp = ($_GET['cp']);
            $vi = ($_GET['vi']);
            $mail = ($_GET['mail']);
            $emailCc = ($_GET['emailCc']); // Ajout du champ email_cc
            $rem = ($_GET['rem']);
            $seg = ($_GET['seg']);
            $id = ($_GET['id']);

            require_once('./config/conx.php');

            $con = conx_bdd();

            $sql="SELECT * FROM clients WHERE numcli = '".$id."'";
            $result = $con->query($sql);
            $row = $result->fetch();


            $count = 0;
            if ($tel != $row['tel']) 
            {
                if ($tel != "") 
                {
                    $con->query("UPDATE clients SET tel = '$tel' WHERE numcli = '$id' ");
                }
                else
                {
                    $con->query("UPDATE clients SET tel = '' WHERE numcli = '$id' ");
                }
                    $count++;
            }
            if ($nom != $row['nom']) 
            {
                if($nom != "")
                {
                    $con->query("UPDATE clients SET nom = '$nom' WHERE numcli = '$id' ");
                }
                else
                {
                    $con->query("UPDATE clients SET nom = '' WHERE numcli = '$id' ");
                }
                $count++;
            }
            if ($prenom != $row['prenom']) 
            {
                if($prenom != "")
                {
                    $con->query("UPDATE clients SET prenom = '$prenom' WHERE numcli = '$id' ");
                }
                else
                {
                    $con->query("UPDATE clients SET prenom = '' WHERE numcli = '$id' ");
                }
                $count++;
            }
            if ($ad != $row['adresse']) 
            {
                if($ad != "")
                {
                    $con->query("UPDATE clients SET adresse = '$ad' WHERE numcli = '$id' ");                
                }
                else
                {
                    $con->query("UPDATE clients SET adresse = '' WHERE numcli = '$id' ");
                }
                $count++;
            }
            if ($cp != $row['cp']) 
            {
                if($cp != "")
                {
                    $con->query("UPDATE clients SET cp = '$cp' WHERE numcli = '$id' ");
                }
                else
                {
                    $con->query("UPDATE clients SET cp = '' WHERE numcli = '$id' ");
                }
                $count++;
            }
            if ($vi != $row['ville']) 
            {
                if($vi != "")
                {
                    $con->query("UPDATE clients SET ville = '$vi' WHERE numcli = '$id' ");
                }
                else
                {
                    $con->query("UPDATE clients SET ville = '' WHERE numcli = '$id' ");
                }
                $count++;
            }
            if ($mail != $row['email']) 
            {
                if($mail != "")
                {
                    $con->query("UPDATE clients SET email = '$mail' WHERE numcli = '$id' ");
                }
                else
                {
                    $con->query("UPDATE clients SET email = '' WHERE numcli = '$id' ");
                }
                $count++;
            }
            // Ajout de la gestion du champ email_cc
            if ($emailCc != $row['email_cc']) 
            {
                if($emailCc != "")
                {
                    $con->query("UPDATE clients SET email_cc = '$emailCc' WHERE numcli = '$id' ");
                }
                else
                {
                    $con->query("UPDATE clients SET email_cc = '' WHERE numcli = '$id' ");
                }
                $count++;
            }
            if ($rem != $row['remise'])
            {
                if($rem != "")
                {
                    $con->query("UPDATE clients SET remise = '$rem' WHERE numcli = '$id' ");
                }
                else
                {
                    $con->query("UPDATE clients SET remise = '' WHERE numcli = '$id' ");
                }
                $count++;
            }
            if ($seg != $row['segment'])
            {
                if($seg != "")
                {
                    $con->query("UPDATE clients SET segment = '$seg' WHERE numcli = '$id' ");
                }
                else
                {
                    $con->query("UPDATE clients SET segment = '' WHERE numcli = '$id' ");
                }
                $count++;
            }
            if ($count > 0) 
            {
        ?>
    <div class="alert alert-success alert-dismissible">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        <strong>Modification réussie!</strong> <?php echo $count; ?> champs ont été modifiés.
    </div>
    <?php
            }
            else
            {
        ?>
    <div class="alert alert-danger alert-dismissible">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        <strong>Erreur !</strong> Les informations sont les mêmes, vérifier le formulaire.
    </div>
    <?php
            }
        ?>
</body>

</html>
