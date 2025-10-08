<!-- Script "Menu" -->


<style type="text/css">
  .dropdown:hover .dropdown-menu,
  .btn-group:hover .dropdown-menu {
    display: block;
  }

  .dropdown-menu {
    margin-top: 0;
  }

  .dropdown-toggle {
    margin-bottom: 2px;
  }

  .navbar .dropdown-toggle,
  .nav-tabs .dropdown-toggle {
    margin-bottom: 0;
  }

  nav.navbar {
    /*background-color: #FF6B6B;*/
    /* Saint-Denis */
    /*background-color: #6BCB77;*/
    /* Saint-Pierre */
    background-color: #4D96FF;
    /* Business */
    /*background-color: #FFD93D;*/
    /* Instance Futur */
  }
</style>

<nav class="navbar navbar-expand-lg navbar-light fixed-top" style="padding-bottom: 0px;">
  <a class="navbar-brand" href="kompass.php" style="margin-right: 5px;">
    <img src="img/logo2.png" width="85" height="36" alt="">
    <p style="margin-bottom: 0px; color: #FFF;font-weight: bold; font-size: 0.85em;">KOMPASS</p>
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navBarDropdown" aria-controls="navBarDropdown" aria-expanded="false" aria-label="Toggle navigation" style=" background-color: #E1E1E1">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navBarDropdown">
    <ul class="navbar-nav mr-auto ">
      <li class="nav-item  dropdown dmenu">
        <a class="nav-link dropdown-toggle" href="#" id="articleDrop" data-toggle="dropdown">
          Articles
        </a>
        <div class="dropdown-menu sm-menu">
          <a class="dropdown-item" href="article.php">Article</a>
          <a class="dropdown-item" href="famille.php">Famille</a>
          <a class="dropdown-item" href="gestionStock.php">Entrée-Sortie</a>
        </div>
      </li>
      <li class="nav-item  dropdown dmenu">
        <a class="nav-link dropdown-toggle" href="#" id="facturationDrop" data-toggle="dropdown">
          Facturation
        </a>
        <div class="dropdown-menu sm-menu">
          <a class="dropdown-item" href="facturation.php">Factures</a>
          <a class="dropdown-item" href="CreateFacture.php">Nouvelle Facture</a>
          <a class="dropdown-item" href="devis.php">Devis</a>
          <a class="dropdown-item" href="CreateDevis.php">Nouveau Devis</a>
          <a class="dropdown-item" href="reglement.php">Historique des<br />règlements</a>
        </div>
      </li>
      <li class="nav-item dropdown dmenu">
        <a class="nav-link dropdown-toggle" href="#" id="fournisseurDrop" data-toggle="dropdown">
          Fournisseurs
        </a>
        <div class="dropdown-menu sm-menu">
          <a class="dropdown-item" href="fournisseur.php">Founisseurs</a>
          <a class="dropdown-item" href="factureAchat.php">Factures d'achats</a>
          <a class="dropdown-item" href="CreateFactureAchat.php">Nouvelle Facture</a>
          <a class="dropdown-item" href="reglementAchat.php">Historique des<br />règlements</a>
        </div>
      </li>
      <li class="nav-item  dropdown dmenu">
        <a class="nav-link dropdown-toggle" href="#" id="commandeDrop" data-toggle="dropdown">
          Commandes
        </a>
        <div class="dropdown-menu sm-menu">
          <a class="dropdown-item" href="commandeIndex.php">Liste des commandes</a>
          <a class="dropdown-item" href="CreateCommande.php">Nouveau bon de commande</a>
          <a class="dropdown-item" href="completedCommande.php">Historique des commandes</a>
          <a class="dropdown-item" href="canceledCommande.php">Commandes annulées</a>
        </div>
      </li>
      <li class="nav-item  dropdown dmenu">
        <a class="nav-link dropdown-toggle" href="#" id="commandeDrop" data-toggle="dropdown">
          Echéancier
        </a>
        <div class="dropdown-menu sm-menu">
          <a class="dropdown-item" href="echanceClient.php">Clients</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="tickets.php" id="commandeDrop">
          Ticket
        </a>
      </li>
    </ul>

  </div>

  <p class="datemenu my-auto ml-3">V.2.3</p>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
    <div class="navbar-nav ml-auto">
      <a class="nav-item nav-link" href="../dashboard/">Dashboard</a>
      <a class="nav-item nav-link <?php echo $menustatus == 0 ? "active" : ""; ?>" href="index.php">Liste PEC</a>
      <a class="nav-item nav-link <?php echo $menustatus == 6 ? "active" : ""; ?>" href="sav.php">SAV</a>
      <!--            <a class="nav-item nav-link <?php echo $menustatus == 7 ? "active" : ""; ?>" href="clo.php">Cloture</a>-->
      <a class="nav-item nav-link <?php echo $menustatus == 1 ? "active" : ""; ?>" href="prise.php">Prise en charge</a>

      <div class="collapse navbar-collapse" id="navBarDropdown">
        <ul class="navbar-nav mr-auto ">
          <li class="nav-item  dropdown dmenu">
            <a class="nav-item nav-link dropdown-toggle <?php echo $menustatus == 3 ? "active" : ""; ?>" href="client.php">Client</a>
            <div class="dropdown-menu sm-menu">
              <a class="dropdown-item" href="client.php">Gestion client</a>
              <a class="dropdown-item" href="segment.php">Gestion segment</a>
            </div>
          </li>
        </ul>
      </div>

      <a class="nav-item nav-link <?php echo $menustatus == 4 ? "active" : ""; ?>" href="ordi.php">Machine</a>
      <a class="nav-item nav-link <?php echo $menustatus == 5 ? "active" : ""; ?>" href="vendeur.php">Vendeur</a>
    </div>
  </div>
</nav>