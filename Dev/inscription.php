<?php
/**
 * Page d'inscription
 * 
 * On arrive à cette page via un lien ou après une validation ratée dans php/validation_inscription.php
 */
require_once 'config.php';
$titre = 'Inscription';
require 'php/entete.php';
?>
<h1>Inscription</h1>
<?php if (!empty($_GET['erreur'])): ?>
    <p>
        <strong>Erreur :</strong> <?= e($_GET['erreur']) ?>
    </p>
<?php endif; ?>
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
    <p>
        <input type="submit" value="S'inscrire">
    </p>
</form>
<?php require 'php/pied.php'; ?>
