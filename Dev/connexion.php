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
<div class="titre">
<h1>Connexion</h1>
</div>
<?php if (!empty($_GET['erreur'])): ?>
    <p>
        <strong>Erreur :</strong> <?= e($_GET['erreur']) ?>
    </p>
<?php endif; ?>
<div class="carte-connexion">
<form method="post" action="php/validation_connection.php">
    <p>
        <label>Email : <input type="email" name="email" required></label>
    </p>
    <p>
        <label>Mot de passe : <input type="password" name="mot_de_passe" required></label>
    </p>
    <div class="bouton-valider">
    <p>
        <input type="submit" value="Se connecter">
    </p>
</div>
</form>
</div>

<p>
    <style>
        .select { user-select: all; }
    </style>
    <small>Comptes tests : <span class="select">user1@etu.univ-amu.fr</span>/<span class="select">user111</span>, <span class="select">user2@etu.univ-amu.fr</span>/<span class="select">user222</span></small>
</p>
<?php require 'php/pied.php'; ?>
<div class="titre">
<h1>Inscription</h1>
</div>
<?php if (!empty($_GET['erreur'])): ?>
    <p>
        <strong>Erreur :</strong> <?= e($_GET['erreur']) ?>
    </p>
<?php endif; ?>
<div class="carte-inscription">
<form method="post" action="php/validation_inscription.php">
    <p>
        <label>Email (@etu.univ-amu.fr) : <input type="email" name="email" required></label>
    </p>
    <p>
        <label>Mot de passe (6 caractères min.) : <input type="password" name="mot_de_passe" required></label>
    </p>
    <p>
        <label>Prénom : <input type="text" name="prenom" required></label>
    </p>
    <p>
        <label>Nom : <input type="text" name="nom" required></label>
    </p>
    <p>
        <label>Diplôme :
        <select name="formation" required>
            <option value="MMI">MMI</option>
            <option value="Info">Info</option>
        </select></label>
    </p>
    <p>
        <label>Année :
        <select name="annee" required>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
        </select></label>
    </p>
    <div class="bouton-valider">
    <p>
        <input type="submit" value="S'inscrire">
    </p>
</div>
</form>
</div>
<?php require 'php/pied.php'; ?>