<?php
// Page de confirmation, affichée après php/validation_publier.php
require_once '../config.php';
exiger_connexion('../connexion.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Annonce enregistrée</title>
    <link rel="icon" type="image/png" href="../img/favcolor.png">
    <link rel="stylesheet" href="../bootstrap-5.3.9-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
    <main class="confirmation-page container">
        <section class="confirmation-carte" aria-labelledby="confirmation-titre">
            <div class="confirmation-icone" aria-hidden="true">✓</div>
            <h1 id="confirmation-titre">Votre annonce a bien été enregistrée !</h1>
            <p>Elle est maintenant disponible dans vos annonces.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a class="btn btn-ud btn-ud-bleu" href="../mes-annonces.php">
                    <span class="texte-centre">Voir mes annonces</span>
                </a>
                <a class="btn btn-ud btn-ud-creme" href="../index.php">
                    <span class="texte-centre">Retour à l’accueil</span>
                </a>
            </div>
        </section>
    </main>
</body>
</html>
