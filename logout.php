<?php
// logout.php
session_start();

// On vide toutes les variables de session
$_SESSION = array();

// On détruit la session
session_destroy();

// Redirection immédiate vers la page de login
header('Location: login.php');
exit;