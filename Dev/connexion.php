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
<h1>Connexion</h1>
<?php if (!empty($_GET['erreur'])): ?>
    <p>
        <strong>Erreur :</strong> <?= e($_GET['erreur']) ?>
    </p>
<?php endif; ?>
<form method="post" action="php/validation_connection.php">
    <p>
        <label>Email : <input type="email" name="email" required></label>
    </p>
    <p>
        <label>Mot de passe : <input type="password" name="mot_de_passe" required></label>
    </p>
    <p>
        <input type="submit" value="Se connecter">
    </p>
</form>
<p>
    <a href="inscription.php">S'inscrire</a>
</p>
<p>
    <style>
        .select { user-select: all; }
    </style>
    <small>Comptes tests : <span class="select">user1@etu.univ-amu.fr</span>/<span class="select">user111</span>, <span class="select">user2@etu.univ-amu.fr</span>/<span class="select">user222</span></small>
</p>
<?php require 'php/pied.php'; ?>
