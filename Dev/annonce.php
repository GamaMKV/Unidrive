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

$st = $pdo->prepare('SELECT a.date, a.heure, a.regulier, a.jours_semaine, a.date_fin,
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
        <a href="index.php" class="btn btn-ud btn-ud-bleu btn-ud-retour">
            <img src="img/icons/retour.svg">
            <span class="texte-centre">Retour</span>
        </a>
    </div>
    <div class="container annonce-layout my-4">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-lg-7 order-1 order-lg-1">
                <div class="carte-trajet-annonce">
                    <div class="trajet-annonce"><?= e($a['depart_libelle']) ?> <img src="img/icons/Arrow.svg"> <?= e($a['arrivee_libelle']) ?></div>
                    <div class="date-regularite">
                        <div class="aller-retour">
                            <div class="date-annonce">
                                Arrivée : le <?= e(date_fr($a['date'])) ?> à <?= e(substr($a['heure'], 0, 5)) ?>
                            </div>
                            <?php if ($a['aller_retour']): ?>
                                <div class="date-annonce">
                                    Retour à <?= e(substr($a['heure_retour'], 0, 5)) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="regularite">
                            <?= $a['regulier'] ? 'Régulier' : 'Ponctuel' ?>
                        </div>
                    </div>
                    <?php
                    $lieux = [
                        ['libelle' => $a['depart_libelle'],  'lat' => $a['depart_lat'],  'lon' => $a['depart_lon']],
                        ['libelle' => $a['arrivee_libelle'], 'lat' => $a['arrivee_lat'], 'lon' => $a['arrivee_lon']],
                    ];
                    $lieux_json = e(json_encode($lieux, JSON_UNESCAPED_UNICODE));
                    ?>
                </div>
            </div>

            <div class="col-12 col-lg-7 order-2 order-lg-2">
                <div id="carte" class="carte-openstreetmap" data-lieux="<?= $lieux_json ?>"></div>
            </div>

            <div class="col-12 col-lg-7 order-3 order-lg-4">
                <div class="horaires-annonce">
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
                        <div class="jours-annonce">
                            <ul class="jours-semaine-statique" aria-label="Jours du trajet">
                                <?php foreach ($jours_semaine as $code => [$nom, $initiale]): ?>
                                    <?php $jour_actif = in_array($code, $jours_selectionnes, true); ?>
                                    <li class="<?= $jour_actif ? 'jour-actif' : 'jour-inactif' ?>"
                                        aria-label="<?= e($nom) ?><?= $jour_actif ? ', trajet prévu' : ', pas de trajet' ?>">
                                        <span aria-hidden="true"><?= e($initiale) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <span>Jusqu'au <?= e(date_fr($a['date_fin'])) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="places-restantes">
                        <img src="img/icons/Person.svg"> <?= (int) $a['places'] ?> place<?= (int) $a['places'] > 1 ? 's' : '' ?> restante<?= (int) $a['places'] > 1 ? 's' : '' ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5 order-4 order-lg-3">
                <div class="description-annonce">
                    <h2 class="h5 mb-3">Description du trajet</h2>
                    <div class="voiture">
                        <img src="img/icons/Car.svg" alt="">
                        <?= e($a['vehicule'] ?: 'Véhicule non précisé') ?>
                    </div>
                    <div class="message-perso">
                        <b>À noter :</b> <?= e($a['message'] ?: 'Aucun message ajouté.') ?>
                    </div>
                </div>

                <div class="carte-profil-annonce">
                    <div class="section-gauche">
                        <div class="zone-conducteur">
                            <div class="avatar-conducteur">
                                <img src="img/pdp/<?= e($a['avatar']) ?>">
                            </div>
                            <div class="infos-conducteur">
                                <div class="nom-conducteur">
                                    <?= e($a['prenom']) ?>
                                </div>
                                <div class="annee">
                                    <?= e($a['formation']) ?>, année <?= $a['annee'] ?>
                                </div>
                                <div class="adresse">
                                    Adresse (add php)
                                </div>
                            </div>
                        </div>
                        <div class="preferences">
                            <ul>
                                <?php foreach (PREFERENCES as $cle => $libelle): ?>
                                    <?php if (!empty($a[$cle])): ?>
                                        <li class="preference-oui"> <img src="img/icons/<?= e($cle) ?>.svg"></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <?php if (!empty($a['afficher_telephone']) && !empty($a['telephone'])
                        || !empty($a['afficher_email']) && !empty($a['email'])): ?>
                        <div class="section-droite">
                            <?php if (!empty($a['afficher_telephone']) && !empty($a['telephone'])): ?>
                                <button type="button" class="icone-tel" aria-label="Afficher le téléphone"
                                    data-bs-toggle="modal" data-bs-target="#contactModal-annonce">
                                    <img src="img/icons/telephone.svg" alt="">
                                </button>
                            <?php endif; ?>
                            <?php if (!empty($a['afficher_email']) && !empty($a['email'])): ?>
                                <button type="button" class="icone-email" aria-label="Afficher l'adresse e-mail"
                                    data-bs-toggle="modal" data-bs-target="#contactModal-annonce">
                                    <img src="img/icons/arobase.png" alt="">
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (!empty($a['afficher_telephone']) && !empty($a['telephone'])
                    || !empty($a['afficher_email']) && !empty($a['email'])): ?>
                    <?php $contact = $a; ?>
                    <?php $contactModalId = 'contactModal-annonce'; ?>
                    <?php require 'php/modal_contact.php'; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="js/carte.js"></script>
<?php require 'php/pied.php'; ?>