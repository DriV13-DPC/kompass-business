<!DOCTYPE html>
<html>
    <head>
        <style>
            table {
                width: 100%;
                border-collapse: collapse;
            }

            table, td, th {
                border: 1px solid black;
                padding: 5px;
            }

            th {text-align: left;}
        </style>
    </head>

    <body>
        <?php
            require_once('./config/conx.php');

            $con = conx_bdd();

            $q = ($_GET['q']);

            $sql="SELECT * FROM bdsav WHERE num = '".$q."'";
            $result = $con->query($sql);

            echo "<table>
            <tr>
            <th>Date de récupération</th>
            <th>Libellé</th>
            <th>Marque</th>
            <th>Couleur</th>
            </tr>";
            while($row = $result->fetch()) {
                echo "<tr>";
                echo "<td>" . $row['daterecup'] . "</td>";
                echo "<td>" . $row['label'] . "</td>";
                echo "<td>" . $row['marque'] . "</td>";
                echo "<td>" . $row['couleur'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        ?>
    </body>
</html>