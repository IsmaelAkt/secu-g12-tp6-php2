<?php
// slide 125 : sessions
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //slide 92 : $_POST
    $nom    = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $points = $_POST['points'] ?? 0;

    if ($nom !== '' && $prenom !== '' && is_numeric($points)) {
        $_SESSION['persons'][] = [
            "nom"    => $nom,
            "prenom" => $prenom,
            "points" => (int)$points,
        ];
    }
}

header('Location: index.php');
exit;