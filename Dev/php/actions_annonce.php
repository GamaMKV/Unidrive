<?php
require_once '../config.php';
$u = exiger_connexion('../connexion.php');
$pdo = getPDO();

$id = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

$st = $pdo->prepare('SELECT id, regulier FROM annonces WHERE id = :id AND id_conducteur = :c');
$st->execute([':id' => $id, ':c' => $u['id']]);
$annonce = $st->fetch();

if ($annonce) {
    switch ($action) {
        case 'plus':
            $sql = 'UPDATE annonces SET places = LEAST(places + 1, 8) WHERE id = :id';
            break;
        case 'moins':
            $sql = 'UPDATE annonces SET places = GREATEST(places - 1, 0) WHERE id = :id';
            break;
        case 'complet':
            $sql = 'UPDATE annonces SET places = 0 WHERE id = :id';
            break;
        case 'pas_cette_semaine':
            $sql = $annonce['regulier']
                ? 'UPDATE annonces SET date = DATE_ADD(GREATEST(date, CURDATE()), INTERVAL 7 DAY) WHERE id = :id'
                : null;
            break;
        case 'supprimer':
            $sql = 'DELETE FROM annonces WHERE id = :id';
            break;
        default:
            $sql = null;
    }
    if ($sql) {
        $pdo->prepare($sql)->execute([':id' => $id]);
    }
}

header('Location: ../mes-annonces.php');
exit;
