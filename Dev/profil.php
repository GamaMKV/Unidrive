<?php

/**
 * Page de profil
 * 
 * On peut mettre à jour le profil. Le formulaire est prérempli avec les données de la 
 * base de données. Certaines de ces informations sont préremplies dans le formulaire de publier.php
 */
require_once 'config.php';
$titre = 'Mon profil';
$u = exiger_connexion();
$st = getPDO()->prepare('SELECT prenom, nom, formation, annee, telephone, bio, vehicule, avatar,
                              pref_animaux, pref_musique, pref_non_fumeur, pref_discussion, pref_calme
                       FROM utilisateurs WHERE id = :id');
$st->execute([':id' => $u['id']]);
$p = $st->fetch();
require 'php/entete.php';
?>
<div class="zone-h1">
    <h1>Mon profil</h1>
    <a href="index.php" class="btn-ud btn-ud-bleu btn-ud-retour">
        <img src="img/icons/retour.svg">
        <span class="texte-centre">Retour</span>
    </a>
</div>
<?php if (isset($_GET['ok'])): ?>
    <div class="maj"><p>Profil mis à jour.</p></div>
<?php endif; ?>
<?php if (isset($_GET['erreur'])): ?>
    <p>
        <strong>Erreur :</strong> données invalides.
    </p>
<?php endif; ?>
<div class="carte-profil">
    <div class="banniere"></div>
    <div class="avatar"></div>
    <div class="zone-nom-bio">
        <div class="zone-nom">
            <h2><?= e($p['prenom']) ?> <?= e($p['nom']) ?></h2>
            <p><?= e($p['formation']) ?>, année <?= e($p['annee']) ?></p>
        </div>
        <div class="biographie">
            <?= e($p['bio']) ?>
        </div>
    </div>
    <hr>
    <div class="zone-preferences">
        <ul>
            <?php foreach (PREFERENCES as $cle => $libelle): ?>
                <li class="<?= $p[$cle] ? 'preference-oui' : 'preference-non' ?>">
                    <?= e($libelle) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<div class="modifier-profil">
    <form method="post" action="php/validation_profil.php">
        <p>
            <label>Prénom : <input type="text" name="prenom" value="<?= e($p['prenom']) ?>" required></label>
        </p>
        <p>
            <label>Nom : <input type="text" name="nom" value="<?= e($p['nom']) ?>" required></label>
        </p>
        <p>
            <label>Diplôme :
                <select name="formation">
                    <option value="MMI" <?= selected($p['formation'] == "MMI") ?>>MMI</option>
                    <option value="Info" <?= selected($p['formation'] == "Info") ?>>Info</option>
                </select></label>
        </p>
        <p>
            <label>Année :
                <select name="annee">
                    <option value="1" <?= selected($p['annee'] == "1") ?>>1</option>
                    <option value="2" <?= selected($p['annee'] == "2") ?>>2</option>
                    <option value="3" <?= selected($p['annee'] == "3") ?>>3</option>
                </select></label>
        </p>
        <p>
            <label>Téléphone : <input type="tel" name="telephone" value="<?= e($p['telephone']) ?>"></label>
        </p>
        <p>
            <label>Bio : <textarea name="bio"><?= e($p['bio']) ?></textarea></label>
        </p>
        <p>
            <label>Véhicule : <input type="text" name="vehicule" value="<?= e($p['vehicule']) ?>"></label>
        </p>
</div>
<div class="carte-preferences">
    <fieldset>
        <legend>Préférences</legend>
        <?php foreach (PREFERENCES as $cle => $libelle): ?>
            <p>
                <?= e($libelle) ?> :
                <label><input type="radio" name="<?= $cle ?>" value="1" <?= checked($p[$cle] == 1) ?>> Oui</label>
                <label><input type="radio" name="<?= $cle ?>" value="0" <?= checked($p[$cle] == 0) ?>> Non</label>
            </p>
        <?php endforeach; ?>
    </fieldset>
</div>
<fieldset>
    <legend>Avatar</legend>
    <?php foreach (AVATARS as $av): ?>
        <label><input type="radio" name="avatar" value="<?= e($av) ?>" <?= checked($p['avatar'] == $av) ?>> <?= e($av) ?></label>
    <?php endforeach; ?>
</fieldset>

<p>
    <input type="submit" value="Enregistrer">
</p>
</form>
<?php require 'php/pied.php'; ?>