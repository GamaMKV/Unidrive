<?php

/**
 * Page de connexion.
 * 
 * Pour démarrer le projet, il y a deux comptes crées.
 */
require_once 'config.php';
$titre = 'Connexion';
$lieux = getPDO()->query('SELECT libelle FROM lieux ORDER BY libelle')->fetchAll(PDO::FETCH_COLUMN);
require 'php/entete.php';
?>

<div class="zone-h1">
    <h1>Connexion</h1>
    <a href="index.php" class="btn btn-ud btn-ud-bleu btn-ud-retour">
        <img src="img/icons/retour.svg">
        <span class="texte-centre">Retour</span>
    </a>
</div>


<div class="container">
    <div class="row align-items-stretch">
        <section class="col-12 col-lg-5">
            <h2 class="text-center">Se connecter</h2>
            <?php if (!empty($_GET['erreur'])): ?>
                <div class="alert alert-danger" role="alert">
                    <strong>Erreur :</strong> <?= e($_GET['erreur']) ?>
                </div>
            <?php endif; ?>
            <form method="post" action="php/validation_connection.php">
                <div class="carte-connexion">
                    <div class="ligne-fomulaire">
                        <label for="email-connexion">E-mail universitaire</label>
                        <input type="email" id="email-connexion" name="email" required>
                    </div>
                    <div class="ligne-fomulaire">
                        <label for="mdp-connexion">Mot de passe</label>
                        <input type="password" id="mdp-connexion" name="mot_de_passe" required>
                    </div>
                </div>
                <div class="valider-connexion">
                    <button type="submit" class="btn btn-ud btn-ud-bleu">
                        <span class="texte-centre">Valider</span>
                    </button>
                </div>
            </form>

            <h2 class="text-center">Connexion rapide</h2>
            <div class="bouton-connexion-rapide">
                ENT<br>
                <img src="img/icons/amu-noir.svg" alt="amU" style="scale: 1.25;">
            </div>
            <p class="text-center border border-dark p-2 mx-auto bg-light" style="max-width: 250px;">
                <small>Comptes tests : <br><span class="user-select-all">user1@etu.univ-amu.fr</span>/<span
                        class="user-select-all">user111</span>,<br><span class="user-select-all">user2@etu.univ-amu.fr</span>/<span
                        class="user-select-all">user222</span></small>
            </p>
        </section>

        <div class="d-none d-lg-flex col-lg-1 justify-content-center">
            <div class="separateur-connexion"></div>
        </div>
        <div class="col-12 d-lg-none">
            <hr class="my-4">
        </div>

        <section class="col-12 col-lg-6">
            <p class="text-center italique">Vous n'avez pas de compte ?</p>
            <h2 id="inscription" class="text-center">S'inscrire</h2>
            <?php if (!empty($_GET['erreur_inscription'])): ?>
                <div class="alert alert-danger" role="alert">
                    <strong>Erreur :</strong> <?= e($_GET['erreur_inscription']) ?>
                </div>
            <?php endif; ?>
            <form method="post" action="php/validation_inscription.php">
                <div class="carte-inscription">
                    <div class="ligne-fomulaire">
                        <label for="email-inscription">E-mail universitaire</label>
                        <input type="email" id="email-inscription" name="email" required>
                    </div>
                    <div class="ligne-fomulaire">
                        <label for="mdp-inscription">Mot de passe (6 caractères min.)</label>
                        <input type="password" id="mdp-inscription" name="mot_de_passe" required>
                    </div>
                    <div class="ligne-fomulaire">
                        <label for="prenom-inscription">Prénom</label>
                        <input type="text" id="prenom-inscription" name="prenom" required>
                    </div>
                    <div class="ligne-fomulaire">
                        <label for="nom-inscription">Nom</label>
                        <input type="text" id="nom-inscription" name="nom" required>
                    </div>
                    <div class="ligne-fomulaire">
                        <label for="adresse-inscription">Ville (facultatif)</label>
                        <input type="search" id="adresse-inscription" name="adresse" list="lieux-inscription">
                        <datalist id="lieux-inscription">
                            <?php foreach ($lieux as $lieu): ?>
                                <option value="<?= e($lieu) ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="ligne-fomulaire">
                        <label for="formation-inscription">Diplôme</label>
                        <select id="formation-inscription" name="formation" required>
                            <option value="MMI">MMI</option>
                            <option value="Info">Info</option>
                        </select>
                    </div>
                    <div class="ligne-fomulaire">
                        <label for="annee-inscription">Année</label>
                        <select id="annee-inscription" name="annee" required>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                        </select>
                    </div>
                </div>
                <div class="valider-connexion">
                    <button type="submit" class="btn btn-ud btn-ud-bleu">
                        <span class="texte-centre">Valider</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
<?php require 'php/pied.php'; ?>