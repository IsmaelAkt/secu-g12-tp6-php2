<?php
// slide 125 : sessions
session_start();

if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
}
$persons = $_SESSION['persons'];

$lignes = count($persons);
$points = array_sum(array_column($persons, 'points'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP6 - Liste des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <table>
        <thead>
            <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Select</th></tr>
        </thead>
        <tbody>
        <!-- boucle foreach -->
        <?php foreach ($persons as $i => $person): ?>
            <tr class="row">
                <td class="col_number"><?= $i + 1 ?></td>
                <td class="col_text"><?= htmlspecialchars($person['nom']) ?></td>
                <td class="col_text"><?= htmlspecialchars($person['prenom']) ?></td>
                <td class="col_number"><?= (int) $person['points'] ?></td>
                <td class="col_chkbox"><input type="checkbox" aria-label="Sélectionner la ligne <?= $i + 1 ?>"></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" id="p1"><?= $lignes ?> ligne(s)</td>
                <td colspan="3" id="p3">Total point(s)= <?= $points ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="actions">
        <form action="dataJson.php" method="get"><button class="btn console">Console Tableau</button></form>
        <form action="formDelete.php" method="get"><button class="btn delete">Supprimer</button></form>
        <form action="formAdd.php" method="get"><button class="btn add">Ajouter</button></form>
    </div>
</main>
</body>
</html>
