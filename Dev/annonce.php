<?php

/**
 * Page pour afficher la fiche complète d'une annonce
 * 
 * On arrive à cette page après avoir cliqué sur le résultat d'une recherche dans resultats.php
 * ou sur une des annonces affichées dans index.php.
 * On affiche toutes les informations de l'annonce, des lieux de départ et arrivée et du covoitureur.
 * Pour afficher la carte interactive, on utilise un attribut data-lieux qui est lu par js/carte.js
 */
require_once 'config.php';
$titre = 'Annonce';
$pdo = getPDO();

$st = $pdo->prepare('SELECT a.date, a.heure, a.duree, a.regulier, a.jours_semaine, a.date_fin,
                            a.aller_retour, a.heure_retour, a.places, a.vehicule, a.message,
                            a.afficher_email, a.afficher_telephone,
                            a.pref_animaux, a.pref_musique, a.pref_non_fumeur, a.pref_discussion, a.pref_calme,
                            l1.libelle AS depart_libelle, l1.latitude AS depart_lat, l1.longitude AS depart_lon,
                            l2.libelle AS arrivee_libelle, l2.latitude AS arrivee_lat, l2.longitude AS arrivee_lon,
                            u.prenom, u.nom, u.formation, u.annee, u.email, u.telephone, u.avatar, u.bio
                     FROM annonces a
                     INNER JOIN lieux l1 ON l1.id = a.depart
                     INNER JOIN lieux l2 ON l2.id = a.arrivee
                     INNER JOIN utilisateurs u ON u.id = a.id_conducteur
                     WHERE a.id = :id');
// Sans id dans l'URL, on cherche l'annonce 0, qui n'existe pas : "Annonce introuvable"
$st->execute([':id' => (int) champ($_GET, 'id')]);
$a = $st->fetch();
require 'php/entete.php';
?>
<?php if (!$a): ?>
    <p>Annonce introuvable.</p>
<?php else: ?>
    <div class="zone-h1">
        <h1>Annonce</h1>
        <a href="index.php" class="btn-ud btn-ud-bleu btn-ud-retour">
            <img src="img/icons/retour.svg">
            <span class="texte-centre">Retour</span>
        </a>
    </div>
    <h2>Trajet <?= e($a['depart_libelle']) ?> → <?= e($a['arrivee_libelle']) ?></h2>

    <?php
    $lieux = [
        ['libelle' => $a['depart_libelle'],  'lat' => $a['depart_lat'],  'lon' => $a['depart_lon']],
        ['libelle' => $a['arrivee_libelle'], 'lat' => $a['arrivee_lat'], 'lon' => $a['arrivee_lon']],
    ];
    $lieux_json = e(json_encode($lieux, JSON_UNESCAPED_UNICODE));
    ?>
    <div id="carte" style="height: 400px; width: 600px" data-lieux="<?= $lieux_json ?>"></div>

    <p>
        Départ : <?= e($a['date']) ?> à <?= e(substr($a['heure'], 0, 5)) ?>
    </p>
    <p>
        Trajet régulier : <?= $a['regulier'] ? 'oui' : 'non' ?>
    </p>
    <?php if ($a['regulier']): ?>
        <p>
            Jours : <?= e(str_replace(',', ', ', $a['jours_semaine'])) ?> (jusqu'au <?= e($a['date_fin']) ?>)
        </p>
    <?php endif; ?>
    <p>
        Aller-retour : <?= $a['aller_retour'] ? 'oui' : 'non' ?>
    </p>
    <?php if ($a['aller_retour']): ?>
        <p>
            Heure de retour : <?= e(substr($a['heure_retour'], 0, 5)) ?>
        </p>
    <?php endif; ?>

    <?php if ($a['duree']): ?>
    Durée : <?= format_duree($a['duree']) ?>, arrivée vers <?= heure_arrivee($a['heure'], $a['duree']) ?>
<?php endif; ?>

    <p>
        Places restantes : <?= (int)$a['places'] ?>
    </p>
    <p>
        Véhicule : <?= e($a['vehicule'] ?: 'non précisé') ?>
    </p>
    <p>
        Message : <?= e($a['message'] ?: '-') ?>
    </p>

    <h2>Préférences</h2>
    <?php foreach (PREFERENCES as $cle => $libelle): ?>
        <p>
            <?= e($libelle) ?> : <?= $a[$cle] ? 'oui' : 'non' ?>
        </p>
    <?php endforeach; ?>

    <h2>Conducteur</h2>
    <img src="img/<?= e($a['avatar']) ?>" alt="Avatar" width="80">
    <p>
        <?= e($a['prenom']) ?> <?= e($a['nom']) ?>
    </p>
    <p>
        Formation : <?= e($a['formation']) ?>, année <?= (int)$a['annee'] ?>
    </p>
    <p>
        Email : <?= $a['afficher_email'] ? e($a['email']) : 'non communiqué' ?>
    </p>
    <p>
        Téléphone : <?= $a['afficher_telephone'] ? e($a['telephone'] ?: 'non renseigné') : 'non communiqué' ?>
    </p>
    <p>
        Bio : <?= e($a['bio'] ?: '-') ?>
    </p>
<?php endif; ?>
<p>
    <a href="index.php">Retour à l'accueil</a>
</p>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="js/carte.js"></script>
<?php require 'php/pied.php'; ?>