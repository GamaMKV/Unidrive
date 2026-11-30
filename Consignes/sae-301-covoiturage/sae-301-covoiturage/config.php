<?php
// Pour un développement en local
define('DB_NAME', 'sae301'); // nom de la base de données
define('DB_USER', 'root');
define('DB_PASS', ''); // mettre "root" pour MAMP
// Pour un développement en local
// define('DB_NAME', 'a25000000'); // remplacer par votre identifiant
// define('DB_USER', 'a25000000'); // remplacer par votre identifiant
// define('DB_PASS', 'secret');

define('JOURS', ['lun', 'mar', 'mer', 'jeu', 'ven', 'sam', 'dim']);
define('AVATARS', ['avatar1.png', 'avatar2.png', 'avatar3.png', 'avatar4.png']);
define('PREFERENCES', [
    'pref_animaux' => 'Animaux',
    'pref_musique' => 'Musique',
    'pref_non_fumeur' => 'Non-fumeur',
    'pref_discussion' => 'Discussion',
    'pref_calme' => 'Calme',
]);

function getPDO() {
    static $pdo = null;
    if ($pdo == null) {
        $dsn = 'mysql:host=localhost;dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function e($valeur) {
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

function demarrer_session() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

function utilisateur_connecte() {
    demarrer_session();
    return $_SESSION['utilisateur'] ?? null;
}

function exiger_connexion($redirection = 'connexion.php') {
    $u = utilisateur_connecte();
    if ($u == null) {
        header('Location: ' . $redirection);
        exit;
    }
    return $u;
}

// Fonction pour faire des boutons radio
function checked($condition) {
    if ($condition) {
        return ' checked';
    } else {
        return '';
    }
}

// Function pour faire des options dans un select
function selected($condition) {
    return $condition ? ' selected' : '';
}

// Renvoie le libellé d'un lieu à partir de son identifiant.
function nom_lieu($pdo, $id) {
    $st = $pdo->prepare('SELECT libelle FROM lieux WHERE id = :id');
    $st->execute([':id' => $id]);
    return $st->fetchColumn();
}

// Résout un lieu choisi dans un select (id, "nouveau") et crée le lieu si besoin.
function resoudre_lieu($pdo, $champ, $libelle_champ, &$erreurs) {
    $choix = $_POST[$champ] ?? '';
    if ($choix == 'nouveau') {
        $libelle = trim($_POST[$champ . '_libelle'] ?? '');
        $lat = $_POST[$champ . '_lat'] ?? '';
        $lon = $_POST[$champ . '_lon'] ?? '';
        if ($libelle == '' || !is_numeric($lat) || !is_numeric($lon)) {
            $erreurs[] = "Nouveau lieu ($libelle_champ) : libellé et coordonnées GPS requis.";
            return null;
        }
        $st = $pdo->prepare('INSERT INTO lieux (libelle, latitude, longitude) VALUES (:l, :la, :lo)');
        $st->execute([':l' => $libelle, ':la' => (float)$lat, ':lo' => (float)$lon]);
        return (int)$pdo->lastInsertId();
    }
    if (ctype_digit((string)$choix)) {
        $st = $pdo->prepare('SELECT id FROM lieux WHERE id = :id');
        $st->execute([':id' => (int)$choix]);
        if ($r = $st->fetch()) {
            return (int)$r['id'];
        }
    }
    $erreurs[] = "Lieu de $libelle_champ invalide.";
    return null;
}