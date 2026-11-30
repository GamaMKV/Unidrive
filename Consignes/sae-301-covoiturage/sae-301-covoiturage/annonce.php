<?php
require_once 'config.php';
$titre = 'Annonce';
$pdo = getPDO();

$st = $pdo->prepare('SELECT a.*, l1.libelle AS depart_libelle, l2.libelle AS arrivee_libelle,
                            u.prenom, u.nom, u.formation, u.annee, u.email, u.telephone, u.avatar, u.bio
                     FROM annonces a
                     JOIN lieux l1 ON l1.id = a.depart
                     JOIN lieux l2 ON l2.id = a.arrivee
                     JOIN utilisateurs u ON u.id = a.id_conducteur
                     WHERE a.id = :id');
$st->execute([':id' => (int)($_GET['id'] ?? 0)]);
$a = $st->fetch();
require 'php/entete.php';
?>
<?php if (!$a): ?>
    <p>Annonce introuvable.</p>
<?php else: ?>
    <h1>Trajet <?= e($a['depart_libelle']) ?> → <?= e($a['arrivee_libelle']) ?></h1>
    <p>Départ : <?= e($a['date']) ?> à <?= e(substr($a['heure'], 0, 5)) ?></p>
    <p>Trajet régulier : <?= $a['regulier'] ? 'oui' : 'non' ?></p>
    <?php if ($a['regulier']): ?>
        <p>Jours : <?= e(str_replace(',', ', ', $a['jours_semaine'])) ?> (jusqu'au <?= e($a['date_fin']) ?>)</p>
    <?php endif; ?>
    <p>Aller-retour : <?= $a['aller_retour'] ? 'oui' : 'non' ?></p>
    <?php if ($a['aller_retour']): ?>
        <p>Heure de retour : <?= e(substr($a['heure_retour'], 0, 5)) ?></p>
    <?php endif; ?>
    <p>Places restantes : <?= (int)$a['places'] ?></p>
    <p>Véhicule : <?= e($a['vehicule'] ?: 'non précisé') ?></p>
    <p>Message : <?= e($a['message'] ?: '-') ?></p>

    <h2>Préférences</h2>
    <?php foreach (PREFERENCES as $cle => $libelle): ?>
        <p><?= e($libelle) ?> : <?= $a[$cle] ? 'oui' : 'non' ?></p>
    <?php endforeach; ?>

    <h2>Conducteur</h2>
    <img src="img/<?= e($a['avatar']) ?>" alt="Avatar" width="80">
    <p><?= e($a['prenom']) ?> <?= e($a['nom']) ?></p>
    <p>Formation : <?= e($a['formation']) ?>, année <?= (int)$a['annee'] ?></p>
    <p>Email : <?= $a['afficher_email'] ? e($a['email']) : 'non communiqué' ?></p>
    <p>Téléphone : <?= $a['afficher_telephone'] ? e($a['telephone'] ?: 'non renseigné') : 'non communiqué' ?></p>
    <p>Bio : <?= e($a['bio'] ?: '-') ?></p>
<?php endif; ?>
<p><a href="index.php">Retour à l'accueil</a></p>
<?php require 'php/pied.php'; ?>
