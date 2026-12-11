<?php

/**
 * Page de création ou de modification d'une annonce.
 *
 * On arrive à cette page quand :
 * - on veut créer une annonce
 * - la validation de la création d'une annonce n'a pas marché
 * - on veut modifier une annonce
 *
 * Le formulaire est rempli avec le tableau $d, en trois étapes.
 * Chaque étape écrase la précédente :
 *   1. valeurs par défaut (nouvelle annonce, préférences du profil)
 *   2. si on modifie une annonce : ses valeurs
 *   3. si la validation a échoué : ce que l'utilisateur avait saisi
 * Le formulaire n'utilise ensuite que $d.
 */
require_once 'config.php';
$titre = 'Proposer un trajet';
$u = exiger_connexion();
$pdo = getPDO();

// Données utiles
$st = $pdo->prepare('SELECT vehicule, pref_animaux, pref_musique, pref_non_fumeur, pref_discussion, pref_calme
                     FROM utilisateurs WHERE id = :id');
$st->execute([':id' => $u['id']]);
$profil = $st->fetch();
$lieux = $pdo->query('SELECT id, libelle FROM lieux ORDER BY id > 4, IF(id > 4, libelle, id)')->fetchAll();

// Étape 1 : valeurs par défaut
$d = [
    'id_annonce' => '',
    'type_trajet' => 'ponctuel',
    'depart' => '',
    'depart_libelle' => '',
    'depart_adresse' => '',
    'depart_lat' => '',
    'depart_lon' => '',
    'arrivee' => '',
    'arrivee_libelle' => '',
    'arrivee_adresse' => '',
    'arrivee_lat' => '',
    'arrivee_lon' => '',
    'date' => '',
    'heure' => '',
    'date_fin' => '',
    'jours' => ['lun', 'mar', 'mer', 'jeu', 'ven'],
    'aller_retour' => 'non',
    'heure_retour' => '',
    'places' => 1,
    'vehicule' => $profil['vehicule'] ?? '',
    'message' => '',
    'afficher_telephone' => 0,
    'afficher_adresse' => 0,
    'afficher_email' => 1,
];
foreach (array_keys(PREFERENCES) as $cle) {
    $d[$cle] = $profil[$cle];
}

// Étape 2 : modification d'une annonce existante
if (isset($_GET['modifier'])) {
    // On ne peut modifier que ses propres annonces
    $st = $pdo->prepare('SELECT a.id, a.regulier, a.depart, a.arrivee, a.date, a.heure, a.date_fin, a.jours_semaine,
                                a.aller_retour, a.heure_retour, a.places, a.vehicule, a.message,
                                a.afficher_telephone, a.afficher_email, a.afficher_adresse,
                                a.pref_animaux, a.pref_musique, a.pref_non_fumeur, a.pref_discussion, a.pref_calme,
                                l1.libelle AS depart_libelle, l2.libelle AS arrivee_libelle
                         FROM annonces a
                         INNER JOIN lieux l1 ON l1.id = a.depart
                         INNER JOIN lieux l2 ON l2.id = a.arrivee
                         WHERE a.id = :id AND a.id_conducteur = :c');
    $st->execute([':id' => (int) $_GET['modifier'], ':c' => $u['id']]);
    $annonce = $st->fetch();
    if (!$annonce) {
        header('Location: mes-annonces.php');
        exit;
    }
    $d['id_annonce'] = $annonce['id'];
    $d['type_trajet'] = $annonce['regulier'] ? 'regulier' : 'ponctuel';
    $d['depart'] = $annonce['depart'];
    $d['depart_libelle'] = $annonce['depart_libelle'];
    $d['arrivee'] = $annonce['arrivee'];
    $d['arrivee_libelle'] = $annonce['arrivee_libelle'];
    $d['date'] = $annonce['date'];
    $d['heure'] = substr($annonce['heure'], 0, 5);
    $d['date_fin'] = $annonce['date_fin'] ?? '';
    $d['jours'] = $annonce['jours_semaine'] ? explode(',', $annonce['jours_semaine']) : [];
    $d['aller_retour'] = $annonce['aller_retour'] ? 'oui' : 'non';
    $d['heure_retour'] = $annonce['heure_retour'] ? substr($annonce['heure_retour'], 0, 5) : '';
    $d['places'] = $annonce['places'];
    $d['vehicule'] = $annonce['vehicule'] ?? '';
    $d['message'] = $annonce['message'] ?? '';
    $d['afficher_telephone'] = $annonce['afficher_telephone'];
    $d['afficher_email'] = $annonce['afficher_email'];
    $d['afficher_adresse'] = $annonce['afficher_adresse'];
    foreach (array_keys(PREFERENCES) as $cle) {
        $d[$cle] = $annonce[$cle];
    }
}

// Étape 3 : la validation a échoué, on remet ce que l'utilisateur avait saisi
if (isset($_SESSION['saisie'])) {
    $saisie = $_SESSION['saisie'];
    unset($_SESSION['saisie']);
    foreach ($d as $cle => $valeur) {
        if (isset($saisie[$cle])) {
            $d[$cle] = $saisie[$cle];
        }
    }
    $d['jours'] = $saisie['jours'] ?? [];
    $d['aller_retour'] = $saisie['aller_retour'] ?? 'non';
}

$noms_jours = [
    'lun' => 'Lundi',
    'mar' => 'Mardi',
    'mer' => 'Mercredi',
    'jeu' => 'Jeudi',
    'ven' => 'Vendredi',
    'sam' => 'Samedi',
    'dim' => 'Dimanche',
];

require 'php/entete.php';
?>

<div class="zone-h1">
    <h1><?= $d['id_annonce'] ? "Modifier l'annonce" : 'Proposer un trajet' ?></h1>
    <a href="index.php" class="btn btn-ud btn-ud-bleu btn-ud-retour">
        <img src="img/icons/retour.svg">
        <span class="texte-centre">Retour</span>
    </a>
</div>

<?php
if (!empty($_SESSION['erreurs'])) {
    $erreursPublication = $_SESSION['erreurs'];
    unset($_SESSION['erreurs']);
    ?>
    <div class="alert alert-danger mx-3" role="alert">
        <strong>Le trajet n’a pas pu être enregistré :</strong>
        <ul class="mb-0">
            <?php foreach ($erreursPublication as $erreurPublication): ?>
                <li><?= e($erreurPublication) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php } ?>
<div class="carte-publier-trajet">
    <form method="post" action="php/validation_publier.php">
        <input type="hidden" name="id_annonce" value="<?= e($d['id_annonce']) ?>">

        <fieldset>
            <div class="slider">
                <input type="radio" id="ponctuel" name="type_trajet" value="ponctuel"
                    <?= checked($d['type_trajet'] == 'ponctuel') ?>>
                <label for="ponctuel">Ponctuel</label>
                <input type="radio" id="regulier" name="type_trajet" value="regulier"
                    <?= checked($d['type_trajet'] == 'regulier') ?>>
                <label for="regulier">Régulier</label>
            </div>
        </fieldset>
        <div class="carte-modif-trajet">
            <input type="date" name="date" value="<?= e($d['date']) ?>" required>

            <div class="modif-depart">
                <label>Départ</label>
                <input type="search" id="depart_libelle" name="depart_libelle" list="lieux"
                    value="<?= e($d['depart_libelle']) ?>" placeholder="Ex. Marseille">
            </div>

            <div class="modif-depart">
                <label>Arrivée</label>
                <input type="search" id="arrivee_libelle" name="arrivee_libelle" list="lieux"
                    value="<?= e($d['arrivee_libelle']) ?>" placeholder="Ex. Arles">
            </div>
            <div style="display: flex; flex-direction:column; align-items:center; gap:10px;">
                <div class="modif-arrivee-retour">
                    <div class="modif-heure-arrivee">
                        <label>Arrivée</label><input type="time" name="heure" value="<?= e($d['heure']) ?>" required>
                    </div>
                    <div id="section-retour">
                        <div class="modif-heure-arrivee">
                            <label>Retour</label><input type="time" name="heure_retour"
                                value="<?= e($d['heure_retour']) ?>">
                        </div>
                    </div>
                </div>
                <div class="demande-retour">
                    <div class="form-check form-switch switch-jaune">
                        <input class="form-check-input" type="checkbox" id="aller_retour" name="aller_retour"
                            value="oui" <?= checked($d['aller_retour'] == 'oui') ?>>
                        <label class="form-check-label" for="aller_retour">Trajet retour ?</label>
                    </div>
                    <hr>
                </div>
            </div>
            <div id="section-regulier" style="<?= $d['type_trajet'] === 'regulier' ? '' : 'display:none' ?>">
                <div class="jours-semaine">
                    <?php foreach ($noms_jours as $code => $nom): ?>
                        <input type="checkbox" id="jour-<?= e($code) ?>" name="jours[]" value="<?= e($code) ?>"
                            <?= checked(in_array($code, $d['jours'])) ?>>
                        <label for="jour-<?= e($code) ?>" title="<?= e($nom) ?>">
                            <span aria-hidden="true"><?= e(substr($nom, 0, 1)) ?></span>
                            <span class="visually-hidden"><?= e($nom) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="date-fin">
                    Date de fin<input type="date" name="date_fin" value="<?= e($d['date_fin']) ?>">
                </div>
            </div>


            <div class="message">
                Message personnalisé<textarea name="message"><?= e($d['message']) ?></textarea>
            </div>
            <div class="bouton-places">
                <img src="img/icons/Person.svg">
                <p style="margin-bottom:5px;">Places disponibles</p>
                <button type="button" data-places-delta="-1" aria-label="Retirer une place"><span
                        class="texte-centre">-</span></button>
                <span id="places-affichage" aria-live="polite"><?= e($d['places']) ?></span>
                <input type="hidden" id="places" name="places" value="<?= e($d['places']) ?>" data-min="1" data-max="8">
                <button type="button" data-places-delta="1" aria-label="Ajouter une place"><span
                        class="texte-centre">+</span></button>

            </div>

            <div class="coordonnees">
                <hr style="margin-top: 5px;">
                <div class="form-check form-switch switch-jaune">
                    <input type="hidden" name="afficher_telephone" value="0">
                    <input class="form-check-input" type="checkbox" id="afficher_telephone" name="afficher_telephone"
                        value="1" <?= checked($d['afficher_telephone'] == 1) ?>>
                    <label class="form-check-label" for="afficher_telephone">Afficher le téléphone</label>
                </div>
                <div class="form-check form-switch switch-jaune">
                    <input type="hidden" name="afficher_adresse" value="0">
                    <input class="form-check-input" type="checkbox" id="afficher_adresse" name="afficher_adresse"
                        value="1" <?= checked($d['afficher_adresse'] == 1) ?>>
                    <label class="form-check-label" for="afficher_adresse">Afficher l'adresse</label>
                </div>
                <div class="form-check form-switch switch-jaune">
                    <input type="hidden" name="afficher_email" value="0">
                    <input class="form-check-input" type="checkbox" id="afficher_email" name="afficher_email" value="1"
                        checked disabled>
                    <label class="form-check-label" for="afficher_email">Afficher l'E-mail</label>
                </div>
            </div>

            <div class="bouton-publier">
                <button type="submit" class="btn btn-ud btn-ud-bleu">
                    <img src="img/icons/plus.svg" alt="">
                    <span
                        class="texte-centre"><?= $d['id_annonce'] ? 'Modifier mon trajet' : 'Publier le trajet' ?></span>
                </button>
            </div>

            <datalist id="lieux">
                <?php foreach ($lieux as $lieu): ?>
                    <option value="<?= e($lieu['libelle']) ?>">
                    <?php endforeach; ?>
            </datalist>
    </form>
</div>
</div>
<script src="js/publier.js?v=<?= filemtime(__DIR__ . '/js/publier.js') ?>"></script>
<?php require 'php/pied.php'; ?>