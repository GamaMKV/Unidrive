<?php
$utilisateur = utilisateur_connecte();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= e($titre ?? 'Covoiturage') ?></title>
</head>
<body>
<nav>
    <a href="index.php">Accueil</a> |
    <?php if ($utilisateur): ?>
        <a href="publier.php">Proposer un trajet</a> |
        <a href="mes-annonces.php">Mes annonces</a> |
        <a href="profil.php">Mon profil</a> |
        <a href="php/deconnexion.php">Déconnexion (<?= e($utilisateur['prenom']) ?>)</a>
    <?php else: ?>
        <a href="connexion.php">Connexion</a>
    <?php endif; ?>
</nav>
<hr>
