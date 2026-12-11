<?php
// Page de confirmation, affichée après php/validation_publier.php
require_once '../config.php';
exiger_connexion('../connexion.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Annonce enregistrée</title>
    <link rel="icon" type="image/png" href="../img/favcolor.png">
</head>
<body>
    <h1>Votre annonce a bien été enregistrée !</h1>
    <p>
        <a href="../index.php">Retour à l'accueil</a>
    </p>
    <p>
        <a href="../mes-annonces.php">Voir mes annonces</a>
    </p>
</body>
</html>
