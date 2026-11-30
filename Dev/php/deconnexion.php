<?php
require_once '../config.php';
demarrer_session();
$_SESSION = [];
session_destroy();
header('Location: ../index.php');
exit;
