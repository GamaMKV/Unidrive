<?php
require_once 'config.php';
$titre = 'Résultats de recherche';
$pdo = getPDO();

// Renvoie les identifiants des lieux correspondant à la recherche (tableau vide si aucun).
// Le texte saisi est prioritaire sur le bouton radio :
// - si un lieu porte exactement ce nom, on prend ce lieu et ses points précis
//   ("Marseille" donne "Marseille" et "Marseille - Metro Noailles")
// - sinon, on prend les lieux dont le nom commence par ce texte
// MySQL ne tient pas compte des majuscules ni des accents.
function lieux_recherche($pdo, $texte, $id) {
    if ($texte !== '') {
        $motif = addcslashes($texte, '%_\\');
        $st = $pdo->prepare('SELECT id FROM lieux WHERE libelle = :l');
        $st->execute([':l' => $texte]);
        $exact = $st->fetchAll(PDO::FETCH_COLUMN);

        $st = $pdo->prepare('SELECT id FROM lieux WHERE libelle LIKE :m');
        $st->execute([':m' => $exact ? $motif . ' - %' : $motif . '%']);
        return array_merge($exact, $st->fetchAll(PDO::FETCH_COLUMN));
    }
    $st = $pdo->prepare('SELECT id FROM lieux WHERE id = :id');
    $st->execute([':id' => (int)$id]);
    return $st->fetchAll(PDO::FETCH_COLUMN);
}

$depart_libelle = champ($_GET, 'depart_libelle');
$arrivee_libelle = champ($_GET, 'arrivee_libelle');
$date = champ($_GET, 'date');
$heure = champ($_GET, 'heure');

$departs = lieux_recherche($pdo, $depart_libelle, champ($_GET, 'depart_id'));
$arrivees = lieux_recherche($pdo, $arrivee_libelle, champ($_GET, 'arrivee_id'));

$erreur = "";
if (!$departs || !$arrivees) {
    $erreur = "Lieu de départ ou d'arrivée introuvable.";
} elseif ($departs == $arrivees) {
    $erreur = "Le départ et l'arrivée doivent être différents.";
} elseif (!date_valide($date)) {
    $erreur = "Date invalide.";
} elseif ($heure !== '' && !heure_valide($heure)) {
    $erreur = "Heure invalide.";
}

$resultats = [];
if (!$erreur) {
    // Noms à afficher dans le rappel des critères
    $nom_depart = $depart_libelle !== '' ? $depart_libelle : nom_lieu($pdo, $departs[0]);
    $nom_arrivee = $arrivee_libelle !== '' ? $arrivee_libelle : nom_lieu($pdo, $arrivees[0]);

    // Un marqueur ? par lieu : 3 lieux donnent "?,?,?"
    $marqueurs_depart = implode(',', array_fill(0, count($departs), '?'));
    $marqueurs_arrivee = implode(',', array_fill(0, count($arrivees), '?'));

    $sql = "SELECT a.id, a.date, a.heure, a.places, a.regulier, a.aller_retour, a.heure_retour,
                   l1.libelle AS depart_libelle, l2.libelle AS arrivee_libelle,
                   u.prenom, u.formation, u.annee
            FROM annonces a
            INNER JOIN lieux l1 ON l1.id = a.depart
            INNER JOIN lieux l2 ON l2.id = a.arrivee
            INNER JOIN utilisateurs u ON u.id = a.id_conducteur
            WHERE a.depart IN ($marqueurs_depart) AND a.arrivee IN ($marqueurs_arrivee) AND a.places > 0
              AND ((a.regulier = 0 AND a.date = ?)
                   OR (a.regulier = 1 AND ? BETWEEN a.date AND a.date_fin
                       AND FIND_IN_SET(?, a.jours_semaine) > 0))";
    // Les valeurs, dans le même ordre que les marqueurs ? de la requête
    $jour = JOURS[(int)date('N', strtotime($date)) - 1];
    $params = array_merge($departs, $arrivees, [$date, $date, $jour]);
    if ($heure !== '') {
        $sql .= ' AND a.heure >= ?';
        $params[] = $heure;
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
        <img src="img/icons/retour.svg">
        <span class="texte-centre">Retour</span>
    </a>
</div>
    <div class="carte-critères">
<?php if ($erreur): ?>
    <p>
        <strong>Erreur :</strong> <?= e($erreur) ?>
    </p>
<?php else: ?>

    <p>
        Critères : <?= e($nom_depart) ?> → <?= e($nom_arrivee) ?>,
       le <?= e($date) ?><?= $heure !== '' ? ' à partir de ' . e($heure) : '' ?>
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
                <?= $r['regulier'] ? 'Régulier' : 'Ponctuel' ?>
            </p>
            <p>
                <?= $r['places'] ?> place<?= $r['places'] > 1 ? 's' : '' ?> restante<?= $r['places'] > 1 ? 's' : '' ?>
            </p>
            <p>
                <?= e(substr($r['heure'], 0, 5)) ?>
            </p>
            <p>
                <?= e($r['depart_libelle']) ?> → <?= e($r['arrivee_libelle']) ?>
            </p>
            <p>
                <?= $r['aller_retour'] ? 'Aller-retour' : 'Aller simple' ?>
            </p>
            <?php if ($r['aller_retour']): ?>
                <p>
                    Retour : <?= $r['regulier'] ? 'les jours indiqués' : e($r['date']) ?> à <?= e(substr($r['heure_retour'], 0, 5)) ?>
                </p>
            <?php endif; ?>
            <div class="carte-profil-resultats">
                <div class="section-gauche">
                    <div class="infos">
                    </div>
                    <div class="preferences">
                    </div>
                </div>
                <div class="section-droite">
                    <div class="icone-tel">
                    </div>
                    <div class="icone-mail">
                    </div>
                </div>
            </div>
            <p>
                Conducteur : <?= e($r['prenom']) ?> (<?= e($r['formation']) ?>, année <?= $r['annee'] ?>)
            </p>
        </a>
    </div>
    <hr>
<?php endforeach; ?>
</div>
<?php require 'php/pied.php'; ?>
