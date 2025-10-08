<?php
$active_site = "kompass-business";

switch ($active_site) {
	case 'saint-denis':
		// ############################# Saint-Denis ######################################
		define('NFAC', 'KOM');
		define('NSAV', 'SAV');
		define('NBDC', 'BDC');
		define('NDEV', 'DEV');
		define('NPEC', 'PEC');
	break;

	case 'saint-pierre':
		// ############################# Saint-Pierre ######################################
		define('NFAC', 'KOMSP');
		define('NSAV', 'SAVSP');
		define('NBDC', 'BDCSP');
		define('NDEV', 'DEVSP');
		define('NPEC', 'PECSP');
	break;

	case 'kompass-business':
		// ############################# Kompass-Business ######################################
		define('NFAC', 'KBS');
		define('NSAV', 'SBS');
		define('NBDC', 'BBS');
		define('NDEV', 'DBS');
		define('NPEC', 'PBS');
	break;
}



