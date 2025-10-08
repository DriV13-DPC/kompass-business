<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	function roundVal($arr){
        return [round($arr,2)];
    }


	$resList = [];
    $debug = 0;
    $startingMonth = date('m');
    $month  =  date('Y-m-d',  strtotime('first day of +0 month -3 year'));
    $endOfMonth = date('Y-m-d',  strtotime('last day of +0 month -3 year'));
	$end = date('Y-m-d',  strtotime('first day of +0 month'));
	while($month < $end){
		
	    $month = date('Y-m-d', strtotime("+1 year", strtotime($month)));
	    $month = date('Y-m-d', strtotime("-4 months", strtotime($month)));

	    $endOfMonth = date('Y-m-d', strtotime("+1 year", strtotime($month)));
	    $endOfMonth = date('Y-m-d', strtotime("-4 months", strtotime($month)));

		for($i=0; $i<4; $i++){

		    $month = date('Y-m-d', strtotime("+1 months", strtotime($month)));
		    $endOfMonth = date('Y-m-d', strtotime("+1 months", strtotime($month)));

			//Get CA entre deux date
			$chiffreAffaireGet = $bdd->query("SELECT SUM(montant) as montant FROM facture WHERE date BETWEEN '$month' AND '$endOfMonth' ");
			$CA = $chiffreAffaireGet->fetch(PDO::FETCH_ASSOC);

			$achatSGet = $bdd->query("SELECT SUM(l.baseAchat) as montantAchat FROM facture f 
				left outer join bdsav b on f.idBdsav = b.num 
				left outer join factureindependant i on f.idFactureIndp = i.id 
				left outer join commande c on f.idCommande = c.id 
				left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or c.listID = l.linkID) WHERE f.date BETWEEN '$month' AND '$endOfMonth'");

			$achatS = $achatSGet->fetch()['montantAchat'];
			$BN = $CA['montant']- $achatS;

			array_push( $resList,[floatval($CA['montant']), $BN]);

		}
	}
	print_r(json_encode($resList));
?>