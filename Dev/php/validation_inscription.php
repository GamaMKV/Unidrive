<?php
require_once '../config.php';

function retour_erreur($message) {
    header('Location: ../connexion.php?erreur_inscription=' . urlencode($message) . '#inscription');
    exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$mdp = $_POST['mot_de_passe'] ?? '';
$prenom = trim($_POST['prenom'] ?? '');
$nom = trim($_POST['nom'] ?? '');
$adresse = trim($_POST['adresse'] ?? '') ?: null;
$formation = $_POST['formation'] ?? '';
$annee = (int)($_POST['annee'] ?? 0);

if ($prenom == '' || $nom == '' || $email == '' || $mdp == '') {
    retour_erreur('Tous les champs obligatoires doivent être remplis.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || substr($email, -strlen("@etu.univ-amu.fr")) !== "@etu.univ-amu.fr") {
    retour_erreur("L'adresse email doit se terminer par @etu.univ-amu.fr.");
}
if (mb_strlen($mdp) < 6) {
    retour_erreur('Le mot de passe doit contenir au moins 6 caractères.');
}
// Valider diplôme et année ?

$pdo = getPDO();
if ($adresse !== null) {
    $st = $pdo->prepare('SELECT libelle FROM lieux WHERE libelle = :adresse ORDER BY id LIMIT 1');
    $st->execute([':adresse' => $adresse]);
    $adresseEnregistree = $st->fetchColumn();
    if ($adresseEnregistree === false) {
        retour_erreur('Choisissez une ville dans la liste.');
    }
    $adresse = $adresseEnregistree;
}

$st = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = :email');
$st->execute([':email' => $email]);
if ($st->fetch()) {
    retour_erreur('Un compte existe déjà avec cette adresse email.');
}

$st = $pdo->prepare('INSERT INTO utilisateurs (prenom, nom, email, mot_de_passe, formation, annee, adresse)
                     VALUES (:prenom, :nom, :email, :mdp, :formation, :annee, :adresse)');
$st->execute([
    ':prenom' => $prenom,
    ':nom' => $nom,
    ':email' => $email,
    ':mdp' => password_hash($mdp, PASSWORD_DEFAULT),
    ':formation' => $formation,
    ':annee' => $annee,
    ':adresse' => $adresse,
]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenue sur UNIDRIVE</title>
    <link rel="icon" type="image/png" href="../img/favcolor.png">
    <link rel="stylesheet" href="../bootstrap-5.3.9-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
    <main class="confirmation-page container">
        <section class="confirmation-carte" aria-labelledby="confirmation-titre">
            <div class="confirmation-icone" aria-hidden="true">✓</div>
            <h1 id="confirmation-titre">Bienvenue <?= e($prenom) ?> !</h1>
            <p>Votre compte a bien été créé.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a class="btn btn-ud btn-ud-bleu" href="../connexion.php">
                    <span class="texte-centre">Se connecter</span>
                </a>
                <a class="btn btn-ud btn-ud-creme" href="../index.php">
                    <span class="texte-centre">Retour à l’accueil</span>
                </a>
            </div>
        </section>
    </main>
</body>
</html>
