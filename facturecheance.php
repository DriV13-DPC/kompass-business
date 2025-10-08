<!DOCTYPE html>
<!--
Script "Page Facturation"
-->

<?php $menustatus = 9; 
?>

<?php
	require_once('./config/var_nmclt.php');
	require_once('./config/conx.php');

    $bdd = conx_bdd();


	$client = $_POST['client'];
	$nb_client = explode(",", $client);
	$begin_date = $_POST['begin'];
	$end_date = $_POST['end'];
	$s = $_POST['soldes'];
	$moyen = $_POST['moyen'];

	$sql = "SELECT f.date,
		f.id,
		c.nom,
		c.prenom,
		b.factureList,
		c.email,
		c.tel,
		f.solde,
		f.montant,
		b.num,
		f.idbdsav,
		f.idFactureIndp,
		f.idCommande,
		i.listID,
		b.signRestitution
		FROM facture f 
		LEFT JOIN bdsav b  on f.idbdsav = b.num  
		LEFT JOIN factureIndependant i on f.idFactureIndp = i.id 
		LEFT JOIN commande h on f.idCommande = h.id 
		LEFT JOIN clients c  on ( b.numcli = c.numcli or i.clientID = c.numcli or h.clientID = c.numcli)
		LEFT JOIN reglement r ON f.id = r.idFact ";

	switch ($s) {
		case 'les_deux':
			$sql .= " WHERE (f.solde <= 0 OR f.solde > 0) ";
			break;

		case 'non_soldes':
			$sql .= " WHERE f.solde > 0 ";
			break;

		case 'solde':
			$sql .= " WHERE f.solde <= 0 ";
			break;
	}

	if ($begin_date != '' && $end_date != '') {
		$sql .= " AND (f.date between '$begin_date' AND '$end_date') ";
	} else if ($begin_date != '' && $end_date == ''){
		$sql .= " AND f.date >= '$begin_date' ";
	} else if ($begin_date == '' && $end_date != ''){
		$sql .= " AND f.date <= '$end_date' ";
	}

	if(count($nb_client) == 1 && $client != ''){
		foreach ($nb_client as $key => $client) {
			$client = trim($client);
			$sql .= " AND (c.tel='$client') ";
		}
	}

	if(count($nb_client) > 1 && $client != ''){
		foreach ($nb_client as $key => $client) {
			$client = trim($client);
			if(0 == $key){
				$sql .= " AND (c.tel='$client' ";
			} else {
				$sql .= " or c.tel='$client' ";
			}
		}
		$sql .= ")";
	}

	if($moyen != '0'){
		$sql .= " AND r.idMoyen = '$moyen' ";
	}

	$sql .= " GROUP BY f.id ORDER BY f.date DESC;";
	echo $sql;
	$smt = $bdd->query($sql);
	$result = $smt->fetchAll(PDO::FETCH_ASSOC);
?>
<html>
	
	
	<?php require ('./view/header.php');?>
    <script type="text/javascript">
        var selectedFacture = [];

        // Récupération des information des factures, chargé dans la variable dataSet
        $(document).ready(function(){
            var factureSet = <?php echo json_encode($result);?>
        // Generation de la DataTable qui contient les informations des factures et les boutons

           $table =  $('#tableFactures').DataTable( {
        
                "createdRow": function( row, data, dataIndex){
                    if(data['solde'] ==  0){
                        $( row ).css( "background-color", "#ADEBAC" );
                    }
                    if (data['idFactureIndp'] > 0){
                        $(row).addClass("factureIndp");
                        $(row).attr("data-id",data['id'])
                    }
                },
                data: factureSet,
				"language": {
              		"url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          		},
                "pageLength": 50,
                order: [[ 1, "desc" ]],
                "columnDefs": [
                    { "width": "8%", "targets": 0 },
                    { "width": "13%", "targets": 1 },
                    { "width": "5%", "targets": 6 },
                ],
                columns: [
                    { title: "Date", data:'date'  },
                    { title: "N° Facture",
                      data: 'id',
                      "render": function(data,type, row){
                        if( row['idbdsav'] > 0 ){
                            return '<a class="btn btn-primary" target="_blank" href="fpdf/newTemplateFacturation.php?q='+row['num']+'">'+'<?php echo NFAC;?>'+'-'+data+'</a>';
                        } else if (row['idFactureIndp'] > 0 ){
                            return '<a class="btn btn-primary" target="_blank" href="fpdf/Facture_ind.php?q='+row['idFactureIndp']+'">'+'<?php echo NFAC;?>'+'-'+data+'</a>';
                        } else if (row['idCommande'] > 0 ){
                            return '<a class="btn btn-primary" target="_blank" href="fpdf/Facture_cmd.php?q='+data+'">'+'<?php echo NFAC;?>'+'-'+data+'</a>';
                        }
                    }},
                    { title: "Client",
                      "render": function (data,type, row ) {
                                    return row['nom'] + ' ' + row['prenom'];
                                }},
                    { title: "N° Tel", data:'tel'  },
                    { title: "Adresse Mail", data:'email'  },
                    { title: "Montant initial", data:'montant',
                    "render": function(data){
                        return '<div style="width:115px;">' +data+ ' €</div>';
                    }},
                    { title: "Solde dû", data:'solde',
                    "render": function(data){
                        return '<div style="width:115px;">' +data+ ' €</div>';
                    }}
                ]
            });
        });
	</script>

<body>
	<?php include("menu.php"); ?>
	<br>
	<br>
	<br>
	<br>
	
	<h3 class="mx-auto">Echeance clients</h3>
	<div class="col-sm col-lg-3 mx-auto">
		<form action="./fpdf/newecheance.php">
			<input method="post" type="hidden" name="sql" value="<?php echo $sql; ?>">
			<button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4" type="submit">Télécharger l'échéance</button>
		</form>
		<form action="./fpdf/allfactureecheance.php">
			<input method="post" type="hidden" name="sql" value="<?php echo $sql; ?>">
			<button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4" type="submit">Tout les Factures</button>
		</form>
	</div>
	<div class="page-section container-fluid col-lg-11 mx-auto" id="facturationList">
		<div class="row">
			<h3>Liste des Factures</h3>
			<button type="button" class="btn" onclick="initMultiDup()" style="background-color: #A0A0A0; width: 220px; color: white; font-weight: bold; font-size: 20px;height: 54px;margin-left: 20px" >Duplication Multiple</button>
		</div>
		<table id="tableFactures" class="display table " width="100%" />
		<!--Modal de reglement -->
		<div class="modal fade" id="reglerModal" tabindex="-1" role="dialog" aria-labelledby="reglerModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered " role="document">
				<div class="modal-content dynamicReglerModal">
					<!-- Contenus dynamique -->                        
				</div>
			</div>
		</div>
	</div>
</body>
</html>

<style type="text/css">
    .selected{
      background: #add8e6 !important; 
    }
</style>