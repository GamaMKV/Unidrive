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
$st = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = :email');
$st->execute([':email' => $email]);
if ($st->fetch()) {
    retour_erreur('Un compte existe déjà avec cette adresse email.');
}

$st = $pdo->prepare('INSERT INTO utilisateurs (prenom, nom, email, mot_de_passe, formation, annee)
                     VALUES (:prenom, :nom, :email, :mdp, :formation, :annee)');
$st->execute([
    ':prenom' => $prenom,
    ':nom' => $nom,
    ':email' => $email,
    ':mdp' => password_hash($mdp, PASSWORD_DEFAULT),
    ':formation' => $formation,
    ':annee' => $annee,
]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bienvenue</title>
    <link rel="icon" type="image/png" href="../img/favcolor.png">
</head>
<body>
    <h1>Bienvenue <?= e($prenom) ?> !</h1>
    <p>
        Votre compte a bien été créé.
    </p>
    <p>
        <a href="../index.php">Retour à l'accueil</a>
    </p>
</body>
</html>
