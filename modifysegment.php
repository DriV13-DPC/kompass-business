<!DOCTYPE html>
<html>

<head>

</head>

<body>
    <?php
            $q = ($_GET['q']);
            $nomseg = ($_GET['nomseg']);
            $comm = ($_GET['comm']);
            $id = ($_GET['id']);

            require_once('./config/conx.php');

            $con = conx_bdd();

            $sql="SELECT * FROM segmentation WHERE idsegment = '".$id."'";
            $result = $con->query($sql);
            $row = $result->fetch();


            $count = 0;
            if ($nomseg != $row['nomsegment']) 
            {
                if ($nomseg != "") 
                {
                    $con->query("UPDATE `clients` SET segment = '$nomseg' WHERE segment = '".$row["nomsegment"]."'");
                    $con->query("UPDATE segmentation SET nomsegment = '$nomseg' WHERE idsegment = '$id' ");
                }
                else
                {
                    $con->query("UPDATE segmentation SET nomsegment = '' WHERE idsegment = '$id' ");
                }
                    $count++;
            }
            if ($comm != $row['commentaire']) 
            {
                if($comm != "")
                {
                    $con->query("UPDATE segmentation SET commentaire = '$comm' WHERE idsegment = '$id' ");
                }
                else
                {
                    $con->query("UPDATE segmentation SET commentaire = '' WHERE idsegment = '$id' ");
                }
                $count++;
            }
            
            if ($count > 0) 
            {
        ?>
    <div class="alert alert-success alert-dismissible">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        <strong>Modifcation réussi!</strong> <?php echo $count; ?> champs ont été modifiés.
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
