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
$st = getPDO()->prepare('SELECT prenom, nom, formation, annee, adresse, telephone, bio, vehicule, avatar, couleur_banniere, email,
                              pref_animaux, pref_musique, pref_non_fumeur, pref_discussion, pref_calme
                       FROM utilisateurs WHERE id = :id');
$st->execute([':id' => $u['id']]);
$p = $st->fetch();
$cleCouleurBanniere = $p['couleur_banniere'] ?? 'jaune';
if (!array_key_exists($cleCouleurBanniere, COULEURS_BANNIERE)) {
    $cleCouleurBanniere = 'jaune';
}
$couleurBanniere = COULEURS_BANNIERE[$cleCouleurBanniere];

$erreurs = [
    'email' => "l'adresse e-mail doit se terminer par @etu.univ-amu.fr.",
    'mdp' => "mot de passe actuel incorrect, rien n'a été modifié.",
    'email_pris' => 'un autre compte utilise déjà cette adresse e-mail.',
];
$erreur = $erreurs[champ($_GET, 'erreur')] ?? 'données invalides.';
require 'php/entete.php';
?>
<div class="zone-h1">
    <h1>Mon profil</h1>
    <a href="index.php" class="btn btn-ud btn-ud-bleu btn-ud-retour">
        <img src="img/icons/retour.svg">
        <span class="texte-centre">Retour</span>
    </a>
</div>
<?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success container my-3" role="status">
        Profil mis à jour.
    </div>
<?php endif; ?>
<?php if (isset($_GET['erreur'])): ?>
    <div class="alert alert-danger container my-3" role="alert">
        <strong>Erreur :</strong> <?= e($erreur) ?>
    </div>
<?php endif; ?>
<div class="container my-4">
    <div class="card carte-profil mx-auto">
        <div class="banniere" style="background-color: <?= e($couleurBanniere) ?>;"></div>
        <div class="card-body">
            <div class="row g-3 g-lg-4 align-items-center">
                <div class="col-12 col-lg-2 order-1">
                    <div class="avatar mx-auto mx-md-0">
                        <img src="img/pdp/<?= e($p['avatar']) ?>" alt="Avatar de <?= e($p['prenom']) ?>">
                    </div>
                </div>
                <div class="col-12 col-lg-6 order-2 zone-nom">
                    <div class="nom-profil"><?= e($p['prenom']) ?> <?= e($p['nom']) ?></div>
                    <div class="formation-profil"><?= e($p['formation']) ?>, année <?= e($p['annee']) ?></div>
                    <div class="adresse-profil">
                        <img src="img/icons/Place Marker.svg" alt="">
                        <?= e($p['adresse']) ?>
                    </div>
                </div>
                <section class="col-12 col-lg-7 order-3 order-lg-4">
                    <div class="profil-bloc h-100">
                        <h2 class="h5 mb-3">Biographie</h2>
                        <p class="biographie mb-0"><?= e($p['bio'] ?: 'Aucune biographie renseignée.') ?></p>
                    </div>
                </section>
                <section class="col-12 col-lg-5 order-4 order-lg-5">
                    <div class="profil-bloc h-100">
                        <h2 class="h5 mb-3">Préférences de trajet</h2>
                        <div class="zone-preferences preferences">
                            <ul>
                                <?php foreach (PREFERENCES as $cle => $libelle): ?>
                                    <?php if (!empty($p[$cle])): ?>
                                        <li class="preference-oui" title="<?= e($libelle) ?>" aria-label="<?= e($libelle) ?>">
                                            <img src="img/icons/<?= e($cle) ?>.svg" alt="">
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </section>
                <div class="col-12 col-lg-4 order-5 order-lg-3 d-flex flex-column gap-2">
                    <a class="btn btn-ud btn-ud-bleu" data-bs-toggle="modal" data-bs-target="#ModifProfil">
                        <span class="texte-centre">Modifier son profil</span>
                    </a>
                    <a class="btn btn-ud btn-ud-rouge" href="php/deconnexion.php">
                        <span class="texte-centre">Déconnexion</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="ModifProfil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Modifier le profil</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>


            <div class="modal-body">
                <form id="form-modif-profil" method="post" action="php/validation_profil.php">
                    <div class="mb-3">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" value="<?= e($p['prenom']) ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" value="<?= e($p['nom']) ?>"
                            required>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="formation" class="form-label">Diplôme</label>
                            <select class="form-select" id="formation" name="formation">
                                <option value="MMI" <?= selected($p['formation'] == "MMI") ?>>MMI</option>
                                <option value="Info" <?= selected($p['formation'] == "Info") ?>>Info</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label for="annee" class="form-label">Année</label>
                            <select class="form-select" id="annee" name="annee">
                                <option value="1" <?= selected($p['annee'] == "1") ?>>1</option>
                                <option value="2" <?= selected($p['annee'] == "2") ?>>2</option>
                                <option value="3" <?= selected($p['annee'] == "3") ?>>3</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse</label>
                        <input type="adresse" class="form-control" id="adresse" name="adresse"
                            value="<?= e($p['adresse']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="telephone" class="form-label">Téléphone</label>
                        <input type="tel" class="form-control" id="telephone" name="telephone"
                            value="<?= e($p['telephone']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="bio" class="form-label">Biographie</label>
                        <textarea class="form-control" id="bio" name="bio" rows="3"><?= e($p['bio']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="vehicule" class="form-label">Véhicule</label>
                        <input type="text" class="form-control" id="vehicule" name="vehicule"
                            value="<?= e($p['vehicule']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="couleur_banniere" class="form-label">Couleur de la bannière</label>
                        <select class="form-select" id="couleur_banniere" name="couleur_banniere">
                            <?php foreach (array_keys(COULEURS_BANNIERE) as $nom): ?>
                                <option value="<?= e($nom) ?>" <?= selected($cleCouleurBanniere == $nom) ?>>
                                    <?= e(ucfirst($nom)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Avatar</label>
                        <div class="row row-cols-3 g-3">
                            <?php foreach (AVATARS as $av): ?>
                                <div class="col text-center">
                                    <label class="avatar-picker">
                                        <input class="visually-hidden" type="radio" name="avatar" value="<?= e($av) ?>"
                                            <?= checked($p['avatar'] == $av) ?>>
                                        <img src="img/pdp/<?= e($av) ?>" class="rounded-circle" width="64" height="64"
                                            alt="Avatar <?= e(pathinfo($av, PATHINFO_FILENAME)) ?>">
                                        <span class="avatar-check">✓</span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p class="fw-semibold">Préférences</p>
                        <?php foreach (PREFERENCES as $cle => $libelle): ?>
                            <div class="row align-items-center preference-modification">
                                <span class="col-6"><?= e($libelle) ?></span>
                                <div class="col-6 d-flex justify-content-center">
                                    <div class="slider slider-preference">
                                        <input type="radio" id="<?= e($cle) ?>-oui" name="<?= e($cle) ?>" value="1"
                                            <?= checked($p[$cle] == 1) ?>>
                                        <label for="<?= e($cle) ?>-oui">Oui</label>
                                        <input type="radio" id="<?= e($cle) ?>-non" name="<?= e($cle) ?>" value="0"
                                            <?= checked($p[$cle] == 0) ?>>
                                        <label for="<?= e($cle) ?>-non">Non</label>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <a class="btn btn-ud btn-ud-rouge" data-bs-dismiss="modal">
                    <span class="texte-centre">Fermer</span>
                </a>
                <button type="submit" class="btn btn-ud btn-ud-bleu" form="form-modif-profil">
                    <span class="texte-centre">Enregistrer</span>
                </button>
            </div>
        </div>
    </div>
</div>
<?php require 'php/pied.php'; ?>