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
<div class="carte-annonce">
    <?php foreach ($annonces as $a): ?>
        <div class="regularite-places">
            <div class="regularite">
                <?= $a['regulier'] ? 'Régulier' : 'Ponctuel' ?>
            </div>
            <div class="places">
                <?= $a['places'] ?> place<?= $a['places'] > 1 ? 's' : '' ?> restante<?= $a['places'] > 1 ? 's' : '' ?>
            </div>
        </div>
        <h2 style="font: 1.75rem var(--font-H2);"><?= e($a['depart_libelle']) ?> → <?= e($a['arrivee_libelle']) ?></h2>
        <?php if (!$a['aller_retour']): ?>
            <p>
                <img src="img/icons/horloge.svg">
                Arrivée : <?= e(substr($a['heure'], 0, 5)) ?>
            </p>
        <?php endif; ?>
        <?php if ($a['aller_retour']): ?>
            <p>
                <img src="img/icons/horloge.svg">
                Aller : <?= e(substr($a['heure'], 0, 5)) ?>
                | Retour : <?= e(substr($a['heure_retour'], 0, 5)) ?>
            </p>
        <?php endif; ?>
        <?php if ($a['regulier']): ?>
            <p> <img src="img/icons/Calendar.svg"> Du <?= e($a['date']) ?> au <?= e($a['date_fin']) ?> </p>
            <p> <?= e(str_replace(',', ', ', $a['jours_semaine'])) ?> </p>
        <?php else: ?>
            <p> <img src="img/icons/Calendar.svg"> Le <?= e($a['date']) ?></p>
        <?php endif; ?>


        <form method="post" action="php/actions_annonce.php">
            <input type="hidden" name="id" value="<?= $a['id'] ?>">
            <div class="bouton-places">
                <img src="img/icons/Person.svg">
                Places restantes : <?= $a['places'] ?>
                <button type="submit" name="action" value="moins">-</button>
                <button type="submit" name="action" value="plus">+</button>
            </div>
            <div class="bouton-complet">
                <button type="submit" name="action" value="complet">Complet</button>
            </div>
            <?php if ($a['regulier']): ?>
                <div class="bouton-suspendre">
                    
                    <button type="submit" name="action" value="pas_cette_semaine"><img src="img/icons/Pause.svg">Suspendre</button>
                </div>
            <?php endif; ?>
            <div class="bouton-supprimer">
                <button type="submit" name="action" value="supprimer"><img src="img/icons/poubelle.svg">Supprimer</button>
            </div>
        </form>
        <div class="modifier-annonce">
            <a href="publier.php?modifier=<?= $a['id'] ?>"> <img src="img/icons/Edit.svg">Modifier</a>
            </div>
    <?php endforeach; ?>
</div>

<button>Publier une annoce</button>

<?php require 'php/pied.php'; ?>