<?php
require_once '../config.php';
demarrer_session();

$email = strtolower(trim($_POST['email'] ?? ''));
$mdp = $_POST['mot_de_passe'] ?? '';

$st = getPDO()->prepare('SELECT id, prenom, mot_de_passe FROM utilisateurs WHERE email = :email');
$st->execute([':email' => $email]);
$u = $st->fetch();

if ($u && password_verify($mdp, $u['mot_de_passe'])) {
    session_regenerate_id(true);
    $_SESSION['utilisateur'] = ['id' => (int)$u['id'], 'prenom' => $u['prenom']];
    $_SESSION['message_connexion'] = 'Connexion réussie. Bienvenue ' . $u['prenom'] . ' !';
    header('Location: ../index.php');
    exit;
}
header('Location: ../connexion.php?erreur=' . urlencode('Email ou mot de passe incorrect.'));
exit;
