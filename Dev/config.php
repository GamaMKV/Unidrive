<?php
// Pour un développement en local
define('DB_NAME', 'sae301'); // nom de la base de données
define('DB_USER', 'root');
define('DB_PASS', ''); // mettre "root" pour MAMP
// Pour un développement en local
// define('DB_NAME', 'a25000000'); // remplacer par votre identifiant
// define('DB_USER', 'a25000000'); // remplacer par votre identifiant
// define('DB_PASS', 'secret');

date_default_timezone_set('Europe/Paris');

define('JOURS', ['lun', 'mar', 'mer', 'jeu', 'ven', 'sam', 'dim']);
define('AVATARS', ['1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg', '6.jpg', '7.jpg', '8.jpg', '9.jpg']);
define('COULEURS_BANNIERE', [
    'jaune' => '#fff0a6',
    'bleu' => 'rgb(171, 215, 255)',
    'vert' => '#c4f1cc',
    'rose' => '#ebc3c3',
]);
define('PREFERENCES', [
    'pref_animaux' => 'Animaux',
    'pref_musique' => 'Musique',
    'pref_non_fumeur' => 'Non-fumeur',
    'pref_discussion' => 'Discussion',
    'pref_calme' => 'Calme',
]);

function getPDO()
{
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

function e($valeur)
{
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

function demarrer_session()
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

function utilisateur_connecte()
{
    demarrer_session();
    return $_SESSION['utilisateur'] ?? null;
}

function exiger_connexion($redirection = 'connexion.php')
{
    $u = utilisateur_connecte();
    if ($u == null) {
        header('Location: ' . $redirection);
        exit;
    }
    return $u;
}

// Fonction pour faire des boutons radio
function checked($condition)
{
    if ($condition) {
        return ' checked';
    } else {
        return '';
    }
}

// Function pour faire des options dans un select
function selected($condition)
{
    return $condition ? ' selected' : '';
}

// Renvoie le libellé d'un lieu à partir de son identifiant.
function nom_lieu($pdo, $id)
{
    $st = $pdo->prepare('SELECT libelle FROM lieux WHERE id = :id');
    $st->execute([':id' => $id]);
    return $st->fetchColumn();
}

// Récupère un champ texte de $_GET ou $_POST, sans espaces autour ('' s'il est absent).
function champ($source, $cle)
{
    $valeur = $source[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// Vérifie qu'une date existe vraiment, au format AAAA-MM-JJ (refuse le 31 février).
function date_valide($date)
{
    return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $m)
        && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

// force le passage en date francaise
function date_fr(string $date): string
{
    return date('d/m/Y', strtotime($date)); // 2026-12-10 → 10/12/2026
}

// Vérifie une heure au format HH:MM.
function heure_valide($heure)
{
    return preg_match('/^([01]\d|2[0-3]):[0-5]\d$/D', $heure) === 1;
}

// Affiche une durée en minutes de façon lisible : 45 donne "45 min", 95 donne "1 h 35".
function format_duree($minutes)
{
    if ($minutes < 60) {
        return $minutes . ' min';
    }
    $reste = $minutes % 60;
    return intdiv($minutes, 60) . ' h' . ($reste ? sprintf(' %02d', $reste) : '');
}

// Calcule l'heure d'arrivée estimée : 06:45 + 75 minutes donne "08:00".
function heure_arrivee($heure, $minutes)
{
    [$h, $m] = explode(':', $heure);
    $total = ((int) $h * 60 + (int) $m + $minutes) % (24 * 60);
    return sprintf('%02d:%02d', intdiv($total, 60), $total % 60);
}

// Cherche les coordonnées GPS d'une adresse ou d'une commune avec le service public
// de géocodage de l'IGN (gratuit, sans clé) : https://data.geopf.fr/geocodage
// Renvoie [latitude, longitude, commune], ou null si le lieu est introuvable ou le service indisponible.
function geocoder($adresse)
{
    $arles = [43.6766, 4.6278];
    $url = 'https://data.geopf.fr/geocodage/search?' . http_build_query([
        'q' => $adresse,
        'limit' => 1,
        'lat' => $arles[0], // favorise les résultats proches d'Arles
        'lon' => $arles[1],
    ]);
    $contexte = stream_context_create(['http' => ['timeout' => 5]]);
    $reponse = @file_get_contents($url, false, $contexte);
    if ($reponse === false) {
        return null;
    }
    $lieu = json_decode($reponse, true)['features'][0] ?? null;
    // Score entre 0 et 1 : en dessous de 0.6, le résultat n'a souvent rien à voir
    if (!$lieu || $lieu['properties']['score'] < 0.6) {
        return null;
    }
    [$lon, $lat] = $lieu['geometry']['coordinates']; // longitude en premier
    // On refuse les lieux à plus de 200 km d'Arles environ (1 degré de latitude = 111 km)
    $dy = ($lat - $arles[0]) * 111;
    $dx = ($lon - $arles[1]) * 111 * cos(deg2rad($arles[0]));
    if (sqrt($dx * $dx + $dy * $dy) > 200) {
        return null;
    }
    return [$lat, $lon, $lieu['properties']['city'] ?? ''];
}

// Résout un lieu choisi dans un select (id, "nouveau") ou saisi dans le datalist.
// À appeler dans une transaction, pour annuler la création du lieu en cas d'erreur.
function resoudre_lieu($pdo, $champ, $libelle_champ, &$erreurs)
{
    $choix = champ($_POST, $champ);
    if ($choix === '' && champ($_POST, $champ . '_libelle') !== '') {
        $libelle = champ($_POST, $champ . '_libelle');
        $st = $pdo->prepare('SELECT id FROM lieux WHERE libelle = :l ORDER BY id LIMIT 1');
        $st->execute([':l' => $libelle]);
        $id = $st->fetchColumn();
        if ($id !== false) {
            return (int) $id;
        }
        $choix = 'nouveau';
    }

    if ($choix == 'nouveau') {
        $libelle = champ($_POST, $champ . '_libelle'); // nom affiché, ex. : Lidl
        $adresse = champ($_POST, $champ . '_adresse'); // sert seulement à trouver les coordonnées
        // On accepte la virgule décimale : 43,67 devient 43.67
        $lat = str_replace(',', '.', champ($_POST, $champ . '_lat'));
        $lon = str_replace(',', '.', champ($_POST, $champ . '_lon'));
        if ($libelle == '') {
            // Pas de nom : l'adresse sert de nom
            $libelle = $adresse;
            $adresse = '';
        }
        if ($libelle == '') {
            $erreurs[] = "Nouveau lieu ($libelle_champ) : indiquez un nom ou une adresse.";
            return null;
        }
        // Nom + adresse : on ajoute la commune devant le nom ("Arles - Lidl"),
        // pour distinguer les Lidl et pour qu'une recherche "Arles" trouve ce lieu
        if ($adresse != '') {
            $coordonnees = geocoder($adresse);
            if (!$coordonnees) {
                $erreurs[] = "Nouveau lieu ($libelle_champ) : adresse introuvable. Précisez la rue et la commune (ex. : 12 rue de la République, Arles).";
                return null;
            }
            [$lat, $lon, $commune] = $coordonnees;
            if ($commune != '' && mb_stripos($libelle, $commune) !== 0) {
                $libelle = $commune . ' - ' . $libelle;
            }
        }
        if (mb_strlen($libelle) > 150) {
            $erreurs[] = "Nouveau lieu ($libelle_champ) : nom trop long (150 caractères maximum).";
            return null;
        }
        // Si un lieu porte déjà ce nom, on le réutilise au lieu de créer un doublon
        $st = $pdo->prepare('SELECT id, latitude, longitude FROM lieux WHERE libelle = :l ORDER BY id LIMIT 1');
        $st->execute([':l' => $libelle]);
        if ($r = $st->fetch()) {
            // Même nom mais à un autre endroit (plus de 500 m environ) : ce n'est pas le même lieu
            if ($adresse != '' && (abs($r['latitude'] - $lat) > 0.005 || abs($r['longitude'] - $lon) > 0.005)) {
                $erreurs[] = "Nouveau lieu ($libelle_champ) : « $libelle » existe déjà à une autre adresse. Choisissez un nom plus précis.";
                return null;
            }
            return (int) $r['id'];
        }
        // Coordonnées non saisies : on les cherche à partir du libellé
        if ($lat == '' && $lon == '') {
            $coordonnees = geocoder($libelle);
            if (!$coordonnees) {
                $erreurs[] = "Nouveau lieu ($libelle_champ) : lieu introuvable. Précisez l'adresse et la commune (ex. : 12 rue de la République, Arles).";
                return null;
            }
            [$lat, $lon] = $coordonnees;
        }
        if (!is_numeric($lat) || !is_numeric($lon) || abs((float) $lat) > 90 || abs((float) $lon) > 180) {
            $erreurs[] = "Nouveau lieu ($libelle_champ) : coordonnées GPS invalides.";
            return null;
        }
        $st = $pdo->prepare('INSERT INTO lieux (libelle, latitude, longitude) VALUES (:l, :la, :lo)');
        $st->execute([':l' => $libelle, ':la' => (float) $lat, ':lo' => (float) $lon]);
        return (int) $pdo->lastInsertId();
    }
    if (ctype_digit($choix)) {
        $st = $pdo->prepare('SELECT id FROM lieux WHERE id = :id');
        $st->execute([':id' => (int) $choix]);
        if ($r = $st->fetch()) {
            return (int) $r['id'];
        }
    }
    $erreurs[] = "Lieu invalide ($libelle_champ).";
    return null;
}
