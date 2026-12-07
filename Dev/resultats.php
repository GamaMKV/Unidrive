<?php
require_once 'config.php';
$titre = 'Résultats de recherche';
$pdo = getPDO();
$jours = JOURS;

// TODO c'est quoi ?
function lieu_recherche($pdo, $texte, $id) {
    $texte = trim($texte);
    if ($texte !== '') {
        $st = $pdo->prepare('SELECT id FROM lieux WHERE libelle = :l LIMIT 1');
        $st->execute([':l' => $texte]);
        $r = $st->fetch();
        return $r ? (int)$r['id'] : null;
    }
    return ctype_digit($id) ? (int)$id : null;
}

$depart = lieu_recherche($pdo, $_GET['depart_libelle'] ?? '', $_GET['depart_id'] ?? '');
$arrivee = lieu_recherche($pdo, $_GET['arrivee_libelle'] ?? '', $_GET['arrivee_id'] ?? '');

$erreur = "";
if (!$depart || !$arrivee) {
    $erreur = "Lieu de départ ou d'arrivée introuvable.";
}

$resultats = [];
if (!$erreur) {
    $sql = "SELECT a.*, l1.libelle AS depart_libelle, l2.libelle AS arrivee_libelle,
                   u.prenom, u.formation, u.annee
            FROM annonces a
            JOIN lieux l1 ON l1.id = a.depart
            JOIN lieux l2 ON l2.id = a.arrivee
            JOIN utilisateurs u ON u.id = a.id_conducteur
            WHERE a.depart = :depart AND a.arrivee = :arrivee AND a.places > 0
              AND ((a.regulier = 0 AND a.date = :date1)
                   OR (a.regulier = 1 AND :date2 BETWEEN a.date AND a.date_fin
                       AND FIND_IN_SET(:jour, a.jours_semaine) > 0))";
    $params = [
        ':depart' => $depart,
        ':arrivee' => $arrivee,
        ':date1' => $_GET['date'],
        ':date2' => $_GET['date'],
        ':jour' => $jours[(int)date('N', strtotime($_GET['date'])) - 1],
    ];
    if ($_GET['heure'] !== '') {
        $sql .= ' AND a.heure >= :heure';
        $params[':heure'] = $_GET['heure'];
    }
    $sql .= ' ORDER BY a.heure';
    $st = $pdo->prepare($sql);
    $st->execute($params);
    $resultats = $st->fetchAll();
}

require 'php/entete.php';
?>
<div class="zone-h1">
    <h1>Résultats</h1>
    <a href="index.php" class="btn-ud btn-ud-bleu btn-ud-retour">
    <img src="img/icons/retour.svg" style="width: 25px; height: 25px; padding-bottom: 4px; margin-right: -5px; margin-left: -5px;">    
    Retour
    </a>
</div>
<?php if ($erreur): ?>
    <p>
        <strong>Erreur :</strong> <?= e($erreur) ?>
    </p>
<?php else: ?>
    <div class="carte-critères">
    <p>
        Critères : <?= e(nom_lieu($pdo, $depart)) ?> → <?= e(nom_lieu($pdo, $arrivee)) ?>,
       le <?= e($_GET['date']) ?><?= $_GET['heure'] !== '' ? ' à partir de ' . e($_GET['heure']) : '' ?>
    </p>
<?php endif; ?>
<p>
    <a href="index.php?<?= http_build_query($_GET) ?>">Modifier les critères</a>
</p>
</div>
<?php if (empty($erreur) && !$resultats): ?>
    <p>Aucune annonce ne correspond à votre recherche.</p>
<?php endif; ?>
<div class="carte-annonces">
<?php foreach ($resultats as $r): ?>
    <div>
        <a href="annonce.php?id=<?= $r['id'] ?>">
            <p>
                Départ à <?= e(substr($r['heure'], 0, 5)) ?> : <?= e($r['depart_libelle']) ?> → <?= e($r['arrivee_libelle']) ?>
            </p>
            <p>
                Places restantes : <?= $r['places'] ?>
            </p>
            <p>
                Trajet régulier : <?= $r['regulier'] ? 'oui' : 'non' ?>
            </p>
            <?php if ($r['regulier']): ?>
                <p>
                    Jours : <?= e(str_replace(',', ', ', $r['jours_semaine'])) ?> (jusqu'au <?= e($r['date_fin']) ?>)
                </p>
            <?php else: ?>
                <p>
                    Date : <?= e($r['date']) ?>
                </p>
            <?php endif; ?>
            <p>
                Aller-retour : <?= $r['aller_retour'] ? 'oui' : 'non' ?>
            </p>
            <?php if ($r['aller_retour']): ?>
                <p>
                    Retour : <?= $r['regulier'] ? 'les jours indiqués' : e($r['date']) ?> à <?= e(substr($r['heure_retour'], 0, 5)) ?>
                </p>
            <?php endif; ?>
            <p>
                Conducteur : <?= e($r['prenom']) ?> (<?= e($r['formation']) ?>, année <?= $r['annee'] ?>)
            </p>
        </a>
    </div>
    <hr>
<?php endforeach; ?>
</div>
<?php require 'php/pied.php'; ?>
