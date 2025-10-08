<?php 
	require_once('./../../config/conx.php');

	$bdd = conx_bdd();

	function roundVal($arr){
        return [round($arr['montant'],2),$arr['date']];
    }

	$baseSql = "SELECT SUM(montant) as montant, date FROM facture";
	$resList = [];

	//Get Benefice journalier
	$jourGet = $bdd->query($baseSql.' WHERE date = \''. date('Y-m-d').'\'');
	$jour = $jourGet->fetch(PDO::FETCH_ASSOC);

	$achatJGet = $bdd->query('SELECT SUM(l.baseAchat) as montantAchat FROM facture f left outer join bdsav b on f.idBdsav = b.num left outer join
		factureindependant i on f.idFactureIndp = i.id left outer join commande c on f.idCommande = c.id left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or c.listID = l.linkID) WHERE f.date = \''. date('Y-m-d').'\'');
	$achatJ = $achatJGet->fetch()['montantAchat'];
	$jour['montant'] = $jour['montant']- $achatJ;

	//Get Benefice Hebdo
	$semaineGet = $bdd->query($baseSql.' WHERE WEEK(NOW()) = WEEK(date) AND YEAR(NOW()) = YEAR(date) ');
	$semaine = $semaineGet->fetch(PDO::FETCH_ASSOC);

	$achatSGet = $bdd->query('SELECT SUM(l.baseAchat) as montantAchat FROM facture f left outer join bdsav b on f.idBdsav = b.num left outer join
		factureindependant i on f.idFactureIndp = i.id left outer join commande c on f.idCommande = c.id left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or c.listID = l.linkID) WHERE WEEK(NOW()) = WEEK(f.date) AND YEAR(NOW()) = YEAR(f.date)');
	$achatS = $achatSGet->fetch()['montantAchat'];
	$semaine['montant'] = $semaine['montant']- $achatS;

	//Get Benefice Mensuel
	$moisGet = $bdd->query($baseSql.' WHERE MONTH(NOW()) = MONTH(date) AND YEAR(NOW()) = YEAR(date) ');
	$mois = $moisGet->fetch(PDO::FETCH_ASSOC);

	$achatMGet = $bdd->query('SELECT SUM(l.baseAchat) as montantAchat FROM facture f left outer join bdsav b on f.idBdsav = b.num left outer join
		factureindependant i on f.idFactureIndp = i.id left outer join commande c on f.idCommande = c.id left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or c.listID = l.linkID) WHERE  MONTH(NOW()) = MONTH(f.date) AND YEAR(NOW()) = YEAR(f.date)');
	$achatM = $achatMGet->fetch()['montantAchat'];
	$mois['montant'] = $mois['montant']- $achatM;

	//Get Benefice Annuel
	$yearGet = $bdd->query($baseSql.' WHERE YEAR(NOW()) = YEAR(date) ');
	$year = $yearGet->fetch(PDO::FETCH_ASSOC);

	$achatYGet = $bdd->query('SELECT SUM(l.baseAchat) as montantAchat FROM facture f left outer join bdsav b on f.idBdsav = b.num left outer join
		factureindependant i on f.idFactureIndp = i.id left outer join commande c on f.idCommande = c.id left outer join listarticletable l on (b.factureList = l.linkID or i.listID = l.linkID or c.listID = l.linkID) WHERE  YEAR(NOW()) = YEAR(f.date) ');
	$achatY = $achatYGet->fetch()['montantAchat'];
	$year['montant'] = $year['montant']- $achatY;


	array_push( $resList, $jour, $semaine, $mois, $year);

    $allConvertedItems = array_map('roundVal', $resList);
	print_r(json_encode($allConvertedItems));
?>