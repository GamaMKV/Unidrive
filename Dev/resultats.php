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
function lieux_recherche($pdo, $texte, $id)
{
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

    // Les identifiants viennent de la base de données : ce sont des entiers, sans risque d'injection
    $ids_depart = implode(',', array_map('intval', $departs));
    $ids_arrivee = implode(',', array_map('intval', $arrivees));

    $sql = "SELECT a.*, l1.libelle AS depart_libelle, l2.libelle AS arrivee_libelle,
                   u.prenom, u.formation, u.annee
            FROM annonces a
            JOIN lieux l1 ON l1.id = a.depart
            JOIN lieux l2 ON l2.id = a.arrivee
            JOIN utilisateurs u ON u.id = a.id_conducteur
            WHERE a.depart IN ($ids_depart) AND a.arrivee IN ($ids_arrivee) AND a.places > 0
              AND ((a.regulier = 0 AND a.date = :date1)
                   OR (a.regulier = 1 AND :date2 BETWEEN a.date AND a.date_fin
                       AND FIND_IN_SET(:jour, a.jours_semaine) > 0))";
    $params = [
        ':date1' => $date,
        ':date2' => $date,
        ':jour' => JOURS[(int)date('N', strtotime($date)) - 1],
    ];
    if ($heure !== '') {
        $sql .= ' AND a.heure >= :heure';
        $params[':heure'] = $heure;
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
<div class="carte-annonce">
    <?php foreach ($resultats as $r): ?>
        <a href="annonce.php?id=<?= $r['id'] ?>">
            <div class="regularite-places">
                <div class="regularite">
                    <?= $r['regulier'] ? 'Régulier' : 'Ponctuel' ?>
                </div>
                <div class="places">
                    <?= $r['places'] ?> place<?= $r['places'] > 1 ? 's' : '' ?> sur 3
                </div>
            </div>
            <div class="heure-arrivee">
                Arrivée à <?= e(substr($r['heure'], 0, 5)) ?>
            </div>
            <div class="trajet">
                <?= e($r['depart_libelle']) ?> → <?= e($r['arrivee_libelle']) ?>
            </div>
            <div class="carte-profil-annonce">
                <div class="section-gauche">
                    <div class="zone-conducteur">
                        <div class="avatar-conducteur">

                        </div>
                        <div class="infos-conducteur">
                            <div class="nom-conducteur">
                                <?= e($r['prenom']) ?>
                            </div>
                            <div class="annee">
                                <?= e($r['formation']) ?>, année <?= $r['annee'] ?>
                            </div>
                            <div class="adresse">
                                Adresse (add php)
                            </div>
                        </div>
                    </div>
                    <div class="preferences">
                        <ul>
                            <?php foreach (PREFERENCES as $cle => $libelle): ?>
                                <?php if (!empty($r[$cle])): ?>
                                    <li class="preference-oui"><?= e($libelle) ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="section-droite">
                    <div class="icone-tel">

                    </div>
                    <div class="icone-email">

                    </div>
                </div>
            </div>
        </a>
    <?php endforeach; ?>
</div>
<?php require 'php/pied.php'; ?>