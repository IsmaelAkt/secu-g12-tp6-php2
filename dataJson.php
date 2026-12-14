<?php

session_start();

$persons = $_SESSION['persons'] ?? [];
$lignes  = count($persons);
$points  = array_sum(array_column($persons, 'points'));

//slide 131 : json_encode
$json = json_encode(['data' => $persons, 'lignes' => $lignes, 'points' => $points], JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Données JSON</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="small">
    <p class="json"><?= htmlspecialchars($json, ENT_NOQUOTES) ?></p>
    <div class="actions"><a class="btn primary" href="index.php">Retour</a></div>
</main>
</body>
</html>