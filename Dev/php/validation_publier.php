<?php
require_once '../config.php';
$u = exiger_connexion('../connexion.php');
$pdo = getPDO();

$idAnnonce = (int)($_POST['id_annonce'] ?? 0);
$retour = '../publier.php' . ($idAnnonce ? '?modifier=' . $idAnnonce : '');
$erreurs = [];

$regulier = ($_POST['type_trajet'] ?? '') == 'regulier';
$date = trim($_POST['date'] ?? '');
$heure = trim($_POST['heure'] ?? '');
$dateFin = $regulier ? trim($_POST['date_fin'] ?? '') : '';
$jours = $regulier ? array_values(array_intersect($_POST['jours'] ?? [], JOURS)) : [];
$aller = ($_POST['aller_retour'] ?? '') == 'oui';
$heureRetour = $aller ? trim($_POST['heure_retour'] ?? '') : '';
$places = (int)($_POST['places'] ?? 0);
$vehicule = trim($_POST['vehicule'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($regulier) {
    if ($dateFin < $date) $erreurs[] = 'Date de fin invalide.';
    if (!$jours) $erreurs[] = 'Choisissez au moins un jour de la semaine.';
}

$departId = null;
$arriveeId = null;
if (!$erreurs) {
    $departId = resoudre_lieu($pdo, 'depart', 'départ', $erreurs);
    $arriveeId = resoudre_lieu($pdo, 'arrivee', 'arrivée', $erreurs);
    if ($departId && $departId == $arriveeId) {
        $erreurs[] = "Le départ et l'arrivée doivent être différents.";
    }
}

if ($erreurs) {
    $_SESSION['erreurs'] = $erreurs;
    $_SESSION['saisie'] = $_POST;
    header('Location: ' . $retour);
    exit;
}

$donnees = [
    'depart' => $departId,
    'arrivee' => $arriveeId,
    'date' => $date,
    'regulier' => $regulier ? 1 : 0,
    'date_fin' => $regulier ? $dateFin : null,
    'jours_semaine' => $regulier ? implode(',', $jours) : null,
    'heure' => $heure,
    'aller_retour' => $aller ? 1 : 0,
    'heure_retour' => $aller ? $heureRetour : null,
    'places' => $places,
    'vehicule' => $vehicule !== '' ? $vehicule : null,
    'message' => $message !== '' ? $message : null,
    'afficher_telephone' => ($_POST['afficher_telephone'] ?? '0') == '1' ? 1 : 0,
    'afficher_email' => ($_POST['afficher_email'] ?? '0') == '1' ? 1 : 0,
];
foreach (array_keys(PREFERENCES) as $cle) {
    $donnees[$cle] = ($_POST[$cle] ?? '0') == '1' ? 1 : 0;
}

$params = [];
foreach ($donnees as $col => $val) {
    $params[':' . $col] = $val;
}

if ($idAnnonce) {
    $set = implode(', ', array_map(fn($c) => "$c = :$c", array_keys($donnees)));
    $st = $pdo->prepare("UPDATE annonces SET $set WHERE id = :id AND id_conducteur = :c");
    $st->execute($params + [':id' => $idAnnonce, ':c' => $u['id']]);
} else {
    $donnees['id_conducteur'] = $u['id'];
    $params[':id_conducteur'] = $u['id'];
    $cols = implode(', ', array_keys($donnees));
    $vals = implode(', ', array_map(fn($c) => ":$c", array_keys($donnees)));
    $st = $pdo->prepare("INSERT INTO annonces ($cols) VALUES ($vals)");
    $st->execute($params);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Annonce enregistrée</title>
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
