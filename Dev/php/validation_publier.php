<?php
require_once '../config.php';
$u = exiger_connexion('../connexion.php');
$pdo = getPDO();

$idAnnonce = (int)champ($_POST, 'id_annonce');
$retour = '../publier.php' . ($idAnnonce ? '?modifier=' . $idAnnonce : '');
$erreurs = [];

// On ne peut modifier que ses propres annonces
if ($idAnnonce) {
    $st = $pdo->prepare('SELECT id FROM annonces WHERE id = :id AND id_conducteur = :c');
    $st->execute([':id' => $idAnnonce, ':c' => $u['id']]);
    if (!$st->fetch()) {
        header('Location: ../mes-annonces.php');
        exit;
    }
}

$regulier = champ($_POST, 'type_trajet') == 'regulier';
$date = champ($_POST, 'date');
$heure = champ($_POST, 'heure');
$duree = champ($_POST, 'duree'); // en minutes, facultatif
$dateFin = $regulier ? champ($_POST, 'date_fin') : '';
$jours = $regulier ? array_values(array_intersect(JOURS, (array)($_POST['jours'] ?? []))) : [];
$aller = champ($_POST, 'aller_retour') == 'oui';
$heureRetour = $aller ? champ($_POST, 'heure_retour') : '';
$places = (int)champ($_POST, 'places');
$vehicule = champ($_POST, 'vehicule');
$message = champ($_POST, 'message');

// Date et heure de départ
// (les dates AAAA-MM-JJ et les heures HH:MM se comparent directement comme du texte)
$aujourdhui = date('Y-m-d');
$dateOk = date_valide($date);
$heureOk = heure_valide($heure);
if (!$dateOk) {
    $erreurs[] = 'Date de départ invalide.';
} elseif ($date < $aujourdhui && !($idAnnonce && $regulier)) {
    // Exception : un trajet régulier déjà commencé reste modifiable
    $erreurs[] = 'La date de départ est déjà passée.';
}
if (!$heureOk) {
    $erreurs[] = 'Heure de départ invalide.';
} elseif (!$idAnnonce && !$regulier && $date == $aujourdhui && $heure < date('H:i')) {
    $erreurs[] = "L'heure de départ est déjà passée.";
}

// Durée estimée du trajet
if ($duree !== '' && (!ctype_digit($duree) || (int)$duree < 1 || (int)$duree > 600)) {
    $erreurs[] = 'La durée du trajet doit être un nombre de minutes entre 1 et 600.';
}

// Trajet régulier
if ($regulier) {
    if (!$jours) {
        $erreurs[] = 'Choisissez au moins un jour de la semaine.';
    }
    if (!date_valide($dateFin) || $dateFin < $date) {
        $erreurs[] = 'Date de fin invalide.';
    } elseif ($dateFin < $aujourdhui) {
        $erreurs[] = 'La date de fin est déjà passée.';
    } elseif ($dateOk && $jours) {
        // Il faut au moins un des jours choisis entre les deux dates (7 jours suffisent à tous les voir)
        $trouve = false;
        for ($i = 0; $i < 7; $i++) {
            $t = strtotime("$date +$i day");
            if (date('Y-m-d', $t) <= $dateFin && in_array(JOURS[date('N', $t) - 1], $jours)) {
                $trouve = true;
            }
        }
        if (!$trouve) {
            $erreurs[] = 'Aucun des jours choisis ne tombe entre la date de départ et la date de fin.';
        }
    }
}

// Retour (le même jour que l'aller)
if ($aller) {
    if (!heure_valide($heureRetour)) {
        $erreurs[] = 'Heure de retour invalide.';
    } elseif ($heureOk && $heureRetour <= $heure) {
        $erreurs[] = "L'heure de retour doit être après l'heure de départ.";
    }
}

if ($places < 1 || $places > 8) {
    $erreurs[] = 'Le nombre de places doit être compris entre 1 et 8.';
}
if (mb_strlen($vehicule) > 100) {
    $erreurs[] = 'Véhicule : 100 caractères maximum.';
}

// Transaction : s'il y a une erreur, les nouveaux lieux ne sont pas gardés dans la base
$pdo->beginTransaction();
$departId = resoudre_lieu($pdo, 'depart', 'départ', $erreurs);
$arriveeId = resoudre_lieu($pdo, 'arrivee', 'arrivée', $erreurs);
if ($departId && $departId == $arriveeId) {
    $erreurs[] = "Le départ et l'arrivée doivent être différents.";
}

if ($erreurs) {
    $pdo->rollBack();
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
    'duree' => $duree !== '' ? (int)$duree : null,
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
$pdo->commit();

// Redirection : actualiser la page de confirmation ne publie pas l'annonce une deuxième fois
header('Location: annonce_enregistree.php');
exit;
