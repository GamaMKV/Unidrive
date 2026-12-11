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
    <a href="index.php" class="btn btn-ud btn-ud-bleu btn-ud-retour">
        <img src="img/icons/retour.svg">
        <span class="texte-centre">Retour</span>
    </a>
</div>
<?php if (!$annonces): ?>
    <p>Aucune annonce en cours.</p>
<?php endif; ?>

<div class="container-fluid">
    <div class="row justify-content-center mes-annonces-list">

        <?php foreach ($annonces as $a): ?>
            <div class="col-12 col-md-6 col-lg-4 col-xxl-3">
                <div class="carte-annonce">
                    <div class="regularite-places">
                        <div class="regularite">
                            <?= $a['regulier'] ? 'Régulier' : 'Ponctuel' ?>
                        </div>
                        <div class="places">
                            <?= $a['places'] ?> place<?= $a['places'] > 1 ? 's' : '' ?> restante<?= $a['places'] > 1 ? 's' : '' ?>
                        </div>
                    </div>
                    <div class="infos-annonce">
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
                            <?php
                            $jours_semaine = [
                                'lun' => ['Lundi', 'L'],
                                'mar' => ['Mardi', 'M'],
                                'mer' => ['Mercredi', 'M'],
                                'jeu' => ['Jeudi', 'J'],
                                'ven' => ['Vendredi', 'V'],
                                'sam' => ['Samedi', 'S'],
                                'dim' => ['Dimanche', 'D'],
                            ];
                            $jours_selectionnes = explode(',', (string) ($a['jours_semaine'] ?? ''));
                            ?>
                            <p> <img src="img/icons/Calendar.svg" style="margin-top:-5px;"> Du <?= e(date_fr($a['date'])) ?> au <?= e(date_fr($a['date_fin'])) ?> </p>
                            <ul class="jours-semaine-statique jours-semaine-statique-mes-annonces" aria-label="Jours du trajet">
                                <?php foreach ($jours_semaine as $code => [$nom, $initiale]): ?>
                                    <?php $jour_actif = in_array($code, $jours_selectionnes, true); ?>
                                    <li class="<?= $jour_actif ? 'jour-actif' : 'jour-inactif' ?>"
                                        aria-label="<?= e($nom) ?><?= $jour_actif ? ', trajet prévu' : ', pas de trajet' ?>">
                                        <span aria-hidden="true"><?= e($initiale) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p> <img src="img/icons/Calendar.svg" style="margin-top:-7px;"> Le <?= e(date_fr($a['date'])) ?></p>
                        <?php endif; ?>
                    </div>
                    <hr>
                    <form method="post" action="php/actions_annonce.php">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <div class="bouton-places">
                            <img src="img/icons/Person.svg">
                            <p style="margin-bottom:5px;">Places restantes</p>
                            <button type="submit" name="action" value="moins"><span class="texte-centre">-</span></button>
                            <?= $a['places'] ?>
                            <button type="submit" name="action" value="plus"><span class="texte-centre">+</span></button>
                        </div>
                        <div class="liste-boutons">
                            <a href="publier.php?modifier=<?= $a['id'] ?>" class="btn btn-ud btn-ud-jaune modifier-annonce">
                                <img src="img/icons/Edit.svg" alt=""> <span class="texte-centre">Modifier</span>
                            </a>
                            <div>
                                <button type="submit" name="action" value="complet" class="btn btn-ud btn-ud-jaune">
                                    <img src="img/icons/Done.svg" alt=""> <span class="texte-centre">Complet</span>
                                </button>
                            </div>
                            <?php if ($a['regulier']): ?>
                                <div>
                                    <button type="submit" name="action" value="pas_cette_semaine" class="btn btn-ud btn-ud-jaune">
                                        <img src="img/icons/Pause.svg" alt=""> <span class="texte-centre">Suspendre</span>
                                    </button>
                                </div>
                            <?php endif; ?>
                            <div>
                                <button type="submit" name="action" value="supprimer" class="btn btn-ud btn-ud-rouge">
                                    <img src="img/icons/poubelle.svg" alt=""> <span class="texte-centre">Supprimer</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>


<div style="text-align: center" ;>
    <a class="btn btn-ud btn-ud-bleu" href="<?= $u ? 'publier.php' : 'connexion.php' ?>">
        <span class="texte-centre">Publier une nouvelle annonce</span>
    </a>
</div>

<?php require 'php/pied.php'; ?>