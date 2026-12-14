<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $id = (int)($_POST['id'] ?? 0);

    if ($id >= 1 && $id <= count($_SESSION['persons'] ?? [])) {
        // supprimer la ligne
        array_splice($_SESSION['persons'], $id - 1, 1);
    }
}

header('Location: index.php');
exit;