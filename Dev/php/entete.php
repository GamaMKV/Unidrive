<?php
$utilisateur = utilisateur_connecte();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre ?? 'UNIDRIVE') ?></title>
  <link rel="stylesheet" href="bootstrap-5.3.9-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
</head>

<body id="top" class="d-flex flex-column min-vh-100">
  <header>
    <nav class="navbar navbar-expand-lg header-ud">

      <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
          <img src="img/Unidrive-Favicon-Noir.svg" alt="Accueil Unidrive" class="logo-ud-header d-lg-none">
          <img src="img/Logo-betn.png" alt="Accueil Unidrive" class="logo-ud-pc d-none d-lg-block">
        </a>

        <a class="unidrive" href="index.php">UNIDRIVE</a>

        <!-- Brger -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
          aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="menu">

          <div class="menu-header d-lg-none">
            <img src="img/Unidrive-Half-Favicon-Noir.svg" alt="" class="logo-ud-header half-logo">
            <div class="ligne-menu-header"></div>
          </div>

          <div class="contenu-header ms-lg-auto">
            <ul class="navbar-nav">
              <?php if ($utilisateur): ?>
                <li class="nav-item d-lg-none">
                  <a class="nav-link" href="profil.php"><span class="texte-centre">Mon profil</span></a>
                </li>
                <li class="nav-item"><a class="nav-link" href="mes-annonces.php"><span class="texte-centre">Mes annonces</span></a></li>
                <li class="nav-item"><a class="nav-link" href="php/deconnexion.php"><span class="texte-centre">Déconnexion</span></a></li>
              <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="connexion.php"><span class="texte-centre">Se connecter</span></a></li>
              <?php endif; ?>

              <li class="nav-item">
              <div style="margin-top:5px;">
                <a class="btn btn-ud btn-ud-bleu" href="<?= $utilisateur ? 'publier.php' : 'connexion.php' ?>">
                  <span class="texte-centre">Publier un trajet</span>
                </a>
              </div>
              </li>
              <?php if ($utilisateur): ?>
                <li class="nav-item d-none d-lg-flex">
                  <a class="nav-link" href="profil.php" aria-label="Mon profil">
                    <img src="img/icons/Person.svg" class="icone-profil-header" alt="">
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </div>





          <!-- Barre de recherche à faire -->

        </div>
      </div>
    </nav>
  </header>
  <main class="flex-grow-1">