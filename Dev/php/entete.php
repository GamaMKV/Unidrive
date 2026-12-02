<?php
$utilisateur = utilisateur_connecte();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? 'Covoiturage') ?></title>
    <link rel="stylesheet" href="bootstrap-5.3.9-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<header>
  <nav class="navbar navbar-expand-lg header-ud">

    <div class="container-fluid">
      <!-- Logo -->
      <a class="navbar-brand" href="index.php">
        <img src="img\Unidrive-Favicon-Noir.svg" alt="Unidrive" class="logo-ud-header">
      </a>
      <a class="unidrive">UNIDRIVE</a>

      <!-- Brger -->
      <button class="navbar-toggler" type="button"
              data-bs-toggle="collapse" data-bs-target="#menu"
              aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu -->
      <div class="collapse navbar-collapse" id="menu">

       <img src="img\Unidrive-Half-Favicon-Noir.svg" alt="Unidrive" class="logo-ud-header half-logo">

        <!-- Barre de recherche à faire -->

        <ul class="navbar-nav">
          <?php if ($utilisateur): ?>
            <li class="nav-item"><a class="nav-link" href="profil.php">Mon profil</a></li>
            <li class="nav-item"><a class="nav-link" href="mes-annonces.php">Mes annonces</a></li>
            <li class="nav-item"><a class="nav-link" href="php/deconnexion.php">Déconnexion</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="connexion.php">Se connecter</a></li>
          <?php endif; ?>

          <a class="btn btn-primary btn-ud" href="<?= $utilisateur ? 'publier.php' : 'connexion.php' ?>">
          Publier un trajet
        </a>

        </ul>

        

        

      </div>
    </div>
  </nav>
</header>
