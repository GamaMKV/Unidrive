<?php
require_once 'config.php';
$titre = 'Résultats de recherche';
$pdo = getPDO();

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
    $st->execute([':id' => (int) $id]);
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

    $sql = "    SELECT a.id, a.date, a.heure, a.places, a.regulier, a.aller_retour, a.heure_retour,
           a.afficher_telephone, a.afficher_email,
                   a.pref_animaux, a.pref_musique, a.pref_non_fumeur, a.pref_discussion, a.pref_calme,
                   l1.libelle AS depart_libelle, l2.libelle AS arrivee_libelle,
           u.prenom, u.formation, u.annee, u.avatar, u.adresse, u.telephone, u.email
            FROM annonces a
            INNER JOIN lieux l1 ON l1.id = a.depart
            INNER JOIN lieux l2 ON l2.id = a.arrivee
            INNER JOIN utilisateurs u ON u.id = a.id_conducteur
            WHERE a.depart IN ($marqueurs_depart) AND a.arrivee IN ($marqueurs_arrivee) AND a.places > 0
              AND ((a.regulier = 0 AND a.date = ?)
                   OR (a.regulier = 1 AND ? BETWEEN a.date AND a.date_fin
                       AND FIND_IN_SET(?, a.jours_semaine) > 0))";
    // Les valeurs, dans le même ordre que les marqueurs ? de la requête
    $jour = JOURS[(int) date('N', strtotime($date)) - 1];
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
    <a href="index.php" class="btn btn-ud btn-ud-bleu btn-ud-retour">
        <img src="img/icons/retour.svg">
        <span class="texte-centre">Retour</span>
    </a>
</div>
        

<div class="carte-criteres">
    <?php if ($erreur): ?>
        <p>
            <strong>Erreur :</strong> <?= e($erreur) ?>
        </p>
    <?php else: ?>

        <p>
            Critères : <?= e($nom_depart) ?> → <?= e($nom_arrivee) ?>,
            le <?= e(date_fr($date)) ?><?= $heure !== '' ? ' à partir de ' . e($heure) : '' ?>
        </p>
    <?php endif; ?>
    <p>
        <a href="index.php?<?= http_build_query($_GET) ?>">Modifier les critères</a>
    </p>
</div>

<?php if (empty($erreur) && !$resultats): ?>
    <p>Aucune annonce ne correspond à votre recherche.</p>
<?php endif; ?>

<div class="container-fluid">
<?php foreach ($resultats as $r): ?>
    <?php $contactModalId = 'contactModal-' . (int) $r['id']; ?>
    <div class="carte-annonce">
        <a class="lien-carte-annonce" href="annonce.php?id=<?= $r['id'] ?>">
            <div class="regularite-places">
                <div class="regularite">
                    <?= $r['regulier'] ? 'Régulier' : 'Ponctuel' ?>
                </div>
                <div class="places">
                    <?= $r['places'] ?> place<?= $r['places'] > 1 ? 's' : '' ?> restante<?= $r['places'] > 1 ? 's' : '' ?>
                </div>
            </div>
            <div class="jour">
                <?= e(date_fr($r['date'])) ?>
            </div>
            <div class="heure-arrivee">
                Arrivée à <?= e(substr($r['heure'], 0, 5)) ?>
            </div>
            <div class="trajet">
                <?= e($r['depart_libelle']) ?> → <?= e($r['arrivee_libelle']) ?>
            </div>
        </a>
        <div class="carte-profil-annonce">
            <a class="section-gauche lien-conducteur" href="annonce.php?id=<?= $r['id'] ?>">
                <div class="zone-conducteur">
                    <div class="avatar-conducteur">
                        <img src="img/pdp/<?= e($r['avatar']) ?>">
                    </div>
                    <div class="infos-conducteur">
                        <div class="nom-conducteur">
                            <?= e($r['prenom']) ?>
                        </div>
                        <div class="annee">
                            <?= e($r['formation']) ?>, année <?= $r['annee'] ?>
                        </div>
                        <div class="adresse">
                            <?= e($r['adresse']) ?>
                        </div>
                    </div>
                </div>
                <div class="preferences">
                     <div class="preferences">
                        <ul>
                            <?php foreach (PREFERENCES as $cle => $libelle): ?>
                                <?php if (!empty($r[$cle])): ?>
                                    <li class="preference-oui"><img src="img/icons/<?= e($cle) ?>.svg"></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </a>
            <?php if (!empty($r['afficher_telephone']) && !empty($r['telephone'])
                || !empty($r['afficher_email']) && !empty($r['email'])): ?>
                <div class="section-droite">
                    <?php if (!empty($r['afficher_telephone']) && !empty($r['telephone'])): ?>
                        <button type="button" class="icone-tel" aria-label="Afficher le téléphone"
                            data-bs-toggle="modal" data-bs-target="#<?= e($contactModalId) ?>">
                            <img src="img/icons/telephone.svg" alt="">
                        </button>
                    <?php endif; ?>
                    <?php if (!empty($r['afficher_email']) && !empty($r['email'])): ?>
                        <button type="button" class="icone-email" aria-label="Afficher l'adresse e-mail"
                            data-bs-toggle="modal" data-bs-target="#<?= e($contactModalId) ?>">
                            <img src="img/icons/arobase.png" alt="">
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            </div>
    </div>
    <?php if (!empty($r['afficher_telephone']) && !empty($r['telephone'])
        || !empty($r['afficher_email']) && !empty($r['email'])): ?>
        <?php $contact = $r; ?>
        <?php require 'php/modal_contact.php'; ?>
    <?php endif; ?>
<?php endforeach; ?>
</div>
<?php require 'php/pied.php'; ?>