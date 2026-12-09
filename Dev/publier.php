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
    'afficher_email' => 1,
];
foreach (array_keys(PREFERENCES) as $cle) { // TODO simplify this
    $d[$cle] = $profil[$cle];
}

// Étape 2 : modification d'une annonce existante
if (isset($_GET['modifier'])) {
    // On ne peut modifier que ses propres annonces
    $st = $pdo->prepare('SELECT id, regulier, depart, arrivee, date, heure, date_fin, jours_semaine,
                                aller_retour, heure_retour, places, vehicule, message,
                                afficher_telephone, afficher_email,
                                pref_animaux, pref_musique, pref_non_fumeur, pref_discussion, pref_calme
                         FROM annonces WHERE id = :id AND id_conducteur = :c');
    $st->execute([':id' => (int) $_GET['modifier'], ':c' => $u['id']]);
    $annonce = $st->fetch();
    if (!$annonce) {
        header('Location: mes-annonces.php');
        exit;
    }
    $d['id_annonce'] = $annonce['id'];
    $d['type_trajet'] = $annonce['regulier'] ? 'regulier' : 'ponctuel';
    $d['depart'] = $annonce['depart'];
    $d['arrivee'] = $annonce['arrivee'];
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
    <a href="index.php" class="btn-ud btn-ud-bleu btn-ud-retour">
        <img src="img/icons/retour.svg">
        <span class="texte-centre">Retour</span>
    </a>
</div>

<?php
// Afficher les erreurs
if (isset($_SESSION['erreurs'])) {
    foreach ($_SESSION['erreurs'] as $err) {
        echo '<p>Erreur : ' . e($err) . '</p>';
    }
    unset($_SESSION['erreurs']);
}
?>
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

        <fieldset>
            <legend>Lieu de départ</legend>
            <p>
                Lieu : <select name="depart">
                    <?php foreach ($lieux as $lieu): ?>
                        <option value="<?= $lieu['id'] ?>" <?= selected($d['depart'] == $lieu['id']) ?>>
                            <?= e($lieu['libelle']) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="nouveau" <?= selected($d['depart'] == "nouveau") ?>>+ Nouveau lieu</option>
                </select>
            </p>
            <div id="nouveau-depart">
                <p>
                    Nom du lieu : <input type="text" name="depart_libelle" value="<?= e($d['depart_libelle']) ?>">
                </p>
                <p>
                    Adresse : <input type="text" name="depart_adresse" value="<?= e($d['depart_adresse']) ?>">
                </p>
            </div>
        </fieldset>

        <fieldset>
            <legend>Lieu d'arrivée</legend>
            <p>
                Lieu : <select name="arrivee">
                    <?php foreach ($lieux as $lieu): ?>
                        <option value="<?= $lieu['id'] ?>" <?= selected($d['arrivee'] == $lieu['id']) ?>>
                            <?= e($lieu['libelle']) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="nouveau" <?= selected($d['arrivee'] == "nouveau") ?>>+ Nouveau lieu</option>
                </select>

            </p>
            <div id="nouveau-arrivee">
                <p>
                    Nom du lieu : <input type="text" name="arrivee_libelle" value="<?= e($d['arrivee_libelle']) ?>">
                </p>
                <p>
                    Adresse : <input type="text" name="arrivee_adresse" value="<?= e($d['arrivee_adresse']) ?>">
                </p>
            </div>
        </fieldset>

        <p>
            Date de départ : <input type="date" name="date" value="<?= e($d['date']) ?>" required>
            Heure de départ : <input type="time" name="heure" value="<?= e($d['heure']) ?>" required>
        </p>

        <div id="section-regulier">
            <p>
                Date de fin : <input type="date" name="date_fin" value="<?= e($d['date_fin']) ?>">
            </p>
            <fieldset>
                <legend>Jours de la semaine</legend>
                <?php foreach ($noms_jours as $code => $nom): ?>
                    <label><input type="checkbox" name="jours[]" value="<?= $code ?>" <?= checked(in_array($code, $d['jours'])) ?>> <?= $nom ?></label>
                <?php endforeach; ?>
            </fieldset>
        </div>

        <fieldset>
            <legend>Trajet retour ?</legend>
            <label><input type="radio" name="aller_retour" value="oui" <?= checked($d['aller_retour'] == 'oui') ?>>
                Oui</label>
            <label><input type="radio" name="aller_retour" value="non" <?= checked($d['aller_retour'] == 'non') ?>>
                Non</label>
        </fieldset>
        <div id="section-retour">
            <p>
                Heure de retour : <input type="time" name="heure_retour" value="<?= e($d['heure_retour']) ?>">
            </p>
        </div>

        <p>
            Nombre de places : <input type="number" name="places" min="1" max="8" value="<?= e($d['places']) ?>"
                required>
        </p>
        <p>
            Véhicule : <input type="text" name="vehicule" value="<?= e($d['vehicule']) ?>">
        </p>

        <fieldset>
            <legend>Préférences</legend>
            <?php foreach (PREFERENCES as $cle => $libelle): ?>
                <p>
                    <?= e($libelle) ?> :
                    <label><input type="radio" name="<?= $cle ?>" value="1" <?= checked($d[$cle] == 1) ?>> Oui</label>
                    <label><input type="radio" name="<?= $cle ?>" value="0" <?= checked($d[$cle] == 0) ?>> Non</label>

                </p>
            <?php endforeach; ?>
        </fieldset>

        <p>
            Message : <textarea name="message"><?= e($d['message']) ?></textarea>
        </p>

        <fieldset>
            <legend>Afficher mes coordonnées</legend>
            <p>
                Téléphone :
                <label><input type="radio" name="afficher_telephone" value="1" <?= checked($d['afficher_telephone'] == 1) ?>> Oui</label>
                <label><input type="radio" name="afficher_telephone" value="0" <?= checked($d['afficher_telephone'] == 0) ?>> Non</label>
            </p>
            <p>
                Email :
                <label><input type="radio" name="afficher_email" value="1" <?= checked($d['afficher_email'] == 1) ?>>
                    Oui</label>
                <label><input type="radio" name="afficher_email" value="0" <?= checked($d['afficher_email'] == 0) ?>>
                    Non</label>
            </p>
        </fieldset>

        <p>
            <input type="submit" value="Publier">
        </p>
    </form>
</div>
<script src="js/publier.js"></script>
<?php require 'php/pied.php'; ?>