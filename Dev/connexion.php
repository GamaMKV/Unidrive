<?php

/**
 * Page de connexion.
 * 
 * Pour démarrer le projet, il y a deux comptes crées.
 */
require_once 'config.php';
$titre = 'Connexion';
require 'php/entete.php';
?>

<div class="zone-h1">
    <h1>Connexion</h1>
    <a href="index.php" class="btn-ud btn-ud-bleu btn-ud-retour">
        <img src="img/icons/retour.svg">
        <span class="texte-centre">Retour</span>
    </a>
</div>


<h2 style="text-align: center;"> Se connecter </h2>
<?php if (!empty($_GET['erreur'])): ?>
    <p>
        <strong>Erreur :</strong> <?= e($_GET['erreur']) ?>
    </p>
<?php endif; ?>
<form method="post" action="php/validation_connection.php">
    <div class="carte-connexion">
        <p>
            <div class="ligne-fomulaire">E-mail(Universitaire)<br><input type="email" name="email" required></div>
        </p>
        <p>
            <div class="ligne-fomulaire">Mot de passe<br><input type="password" name="mot_de_passe" required></div>
        </p>
    </div>
    <div class="valider-connexion">
        <p>
            <input type="submit" value="Valider">
        </p>
    </div>
</form>

<h2 style="text-align: center;">Connexion Rapide</h2>
<div class="bouton-connexion-rapide">
ENT<br>
<img src="img/icons/amu-noir.svg" alt="amU" style="scale: 1.25;">
</div>
<p
    style="text-align: center; border: 1px solid black; padding: 10px; margin: auto; max-width: 250px; background-color: #f8f9fa;">
    <style>
        .select {
            user-select: all;
        }
    </style>
    <small>Comptes tests : <br><span class="select">user1@etu.univ-amu.fr</span>/<span
            class="select">user111</span>,<br><span class="select">user2@etu.univ-amu.fr</span>/<span
            class="select">user222</span></small>

</p>
<hr style="margin-top: 20px;">
<p style="text-align: center;" class="italique">Vous n'avez pas de compte ? </p>
<h2 id="inscription" style="text-align: center;">S'inscrire</h2>
<?php if (!empty($_GET['erreur_inscription'])): ?>
    <p>
        <strong>Erreur :</strong> <?= e($_GET['erreur_inscription']) ?>
    </p>
<?php endif; ?>
<form method="post" action="php/validation_inscription.php">
    <div class="carte-inscription">
        <p>
            <div class="ligne-fomulaire">Email (Universitaire)<br><input type="email" name="email" required></div>
        </p>

        <p>
            <div class="ligne-fomulaire">Mot de passe (6 caractères min.)<br><input type="password" name="mot_de_passe" required></div>
        </p>

        <p>
            <div class="ligne-fomulaire">Prénom<br><input type="text" name="prenom" required></div>
        </p>

        <p>
            <div class="ligne-fomulaire">Nom<br><input type="text" name="nom" required></div>
        </p>

        <p>
            <div class="ligne-fomulaire">Diplôme
                <select name="formation" required>
                    <option value="MMI">MMI</option>
                    <option value="Info">Info</option>
                </select></div>
        </p>

        <p>
            <div class="ligne-fomulaire">Année
                <select name="annee" required>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                </select></div>
        </p>
</div>
    </div>
    <div class="valider-connexion">
        <p>
            <input type="submit" value="Valider">
        </p>
    </div>
</form>
<?php require 'php/pied.php'; ?>