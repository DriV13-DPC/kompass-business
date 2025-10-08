<?php
	require_once('./config/conx.php');

    $bdd = conx_bdd();

	$q = ($_GET['q']);

	$id = ($_GET['id']);
    
	$result = $bdd->query("SELECT * FROM bdsav WHERE numcli = '".$id."'");

	?>
	<div class="page-section container-fluid col-lg-11 mx-auto my-5">
		<table id="recap" class="table">
			<thead class="thead-light">
				<tr>
					<th scope="col">Date</th>
					<th scope="col">Machine</th>
					<th scope="col">Symptome</th>
					<th scope="col">Avis technicien</th>
				</tr>
			</thead>
			<tbody>
	<?php
    while ($donnees = $result->fetch())
    {
    	$codmach = $donnees['codmach'];
    	$mach = $bdd->query("SELECT * FROM machines WHERE code = '$codmach'");
    	$rowmach = $mach->fetch();
    	echo '<tr>';
    	echo '<th scope="row">' . date('d/m/Y H:i', strtotime($donnees['daterecup'])) . '</th>';
    	echo '<td>' . $rowmach['marque'] ." ". $rowmach['label'] ." ". $rowmach['couleur'] . '</td>';
    	echo '<td>' . $donnees['sympt'] . '</td>';
    	echo '<td>' . $donnees['avisvend'] . '</td>';
    	echo '</tr>';
    }
?>
</tbody>
</table>
</div>