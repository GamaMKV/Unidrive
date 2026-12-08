<?php
/**
 * Page d'affichage des annonces d'un utilisateur connecté.
 * 
 * On affiche seulement les annonces en cours :
 * - Pour les annonces uniques : celles qui commencent aujourd'hui ou après
 * - Pour les annonces périodiques : celles qui finissent aujourd'hui ou après
 * 
 */
require_once 'config.php';
$titre = 'Mes annonces';
$u = exiger_connexion();
$pdo = getPDO();

$st = $pdo->prepare('SELECT a.id, a.date, a.heure, a.aller_retour, a.heure_retour, a.regulier,
                            a.jours_semaine, a.date_fin, a.places,
                            l1.libelle AS depart_libelle, l2.libelle AS arrivee_libelle
                     FROM annonces a
                     INNER JOIN lieux l1 ON l1.id = a.depart
                     INNER JOIN lieux l2 ON l2.id = a.arrivee
                     WHERE a.id_conducteur = :c
                       AND ((a.regulier = 0 AND a.date >= CURDATE())
                            OR (a.regulier = 1 AND a.date_fin >= CURDATE()))
                     ORDER BY a.date, a.heure');
$st->execute([':c' => $u['id']]);
$annonces = $st->fetchAll();
require 'php/entete.php';
?>
<div class="zone-h1">
    <h1>Mes annonces</h1>
    <a href="index.php" class="btn-ud btn-ud-bleu btn-ud-retour">
        <img src="img/icons/retour.svg">    
        <span class="texte-centre">Retour</span>
    </a>
</div>
<?php if (!$annonces): ?>
    <p>Aucune annonce en cours.</p>
<?php endif; ?>
<div class="carte-annonces">
<?php foreach ($annonces as $a): ?>
    <div>
        <p>
            <strong><?= e($a['depart_libelle']) ?> → <?= e($a['arrivee_libelle']) ?></strong>
        </p>
        <p>
            Départ : <?= e($a['date']) ?> à <?= e(substr($a['heure'], 0, 5)) ?>
        </p>
        <?php if ($a['aller_retour']): ?>
            <p>
                Retour à <?= e(substr($a['heure_retour'], 0, 5)) ?>
            </p>
        <?php endif; ?>
        <?php if ($a['regulier']): ?>
            <p>
                Trajet régulier (<?= e(str_replace(',', ', ', $a['jours_semaine'])) ?>) jusqu'au <?= e($a['date_fin']) ?>
            </p>
        <?php endif; ?>

        <form method="post" action="php/actions_annonce.php">
            <input type="hidden" name="id" value="<?= $a['id'] ?>">
            <p>
                Places restantes : <?= $a['places'] ?>
                <button type="submit" name="action" value="moins">-</button>
                <button type="submit" name="action" value="plus">+</button>
            </p>
            <p>
                <button type="submit" name="action" value="complet">Marquer complet</button>
                <?php if ($a['regulier']): ?>
                    <button type="submit" name="action" value="pas_cette_semaine">Pas cette semaine</button>
                <?php endif; ?>
                <button type="submit" name="action" value="supprimer">Supprimer</button>
            </p>
        </form>
        <p>
            <a href="publier.php?modifier=<?= $a['id'] ?>">Modifier cette annonce</a>
        </p>
    </div>

    <hr>
<?php endforeach; ?>
</div>
<?php require 'php/pied.php'; ?>
