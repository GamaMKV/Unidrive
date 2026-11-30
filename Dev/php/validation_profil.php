<?php
require_once '../config.php';
$u = exiger_connexion('../connexion.php');

$prenom = trim($_POST['prenom'] ?? '');
$nom = trim($_POST['nom'] ?? '');
$formation = $_POST['formation'] ?? '';
$annee = (int)($_POST['annee'] ?? 0);

if ($prenom == '' || $nom == '' || !in_array($formation, ['MMI', 'Info']) || $annee < 1 || $annee > 3) {
    header('Location: ../profil.php?erreur=1');
    exit;
}

$avatar = in_array($_POST['avatar'] ?? '', AVATARS) ? $_POST['avatar'] : 'avatar1.png';
$telephone = trim($_POST['telephone'] ?? '') ?: null;
$bio = trim($_POST['bio'] ?? '') ?: null;
$vehicule = trim($_POST['vehicule'] ?? '') ?: null;

$params = [
    ':prenom' => $prenom, ':nom' => $nom, ':formation' => $formation, ':annee' => $annee,
    ':tel' => $telephone, ':bio' => $bio, ':vehicule' => $vehicule, ':avatar' => $avatar, ':id' => $u['id'],
];
$sets = 'prenom = :prenom, nom = :nom, formation = :formation, annee = :annee,
         telephone = :tel, bio = :bio, vehicule = :vehicule, avatar = :avatar';
foreach (array_keys(PREFERENCES) as $cle) {
    $params[':' . $cle] = ($_POST[$cle] ?? '0') == '1' ? 1 : 0;
    $sets .= ", $cle = :$cle";
}

getPDO()->prepare("UPDATE utilisateurs SET $sets WHERE id = :id")->execute($params);
$_SESSION['utilisateur']['prenom'] = $prenom;

header('Location: ../profil.php?ok=1');
exit;
