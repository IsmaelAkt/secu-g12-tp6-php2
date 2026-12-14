<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="small">
    <form action="addPerson.php" method="post">
        <label>Nom: <input type="text" name="nom" required></label>
        <label>Prénom: <input type="text" name="prenom" required></label>
        <label>Points: <input type="number" name="points" min="0" required></label>
        <div class="actions">
            <button type="submit" class="btn primary">Ajouter</button>
            <a class="btn primary" href="index.php">Annuler</a>
        </div>
    </form>
</main>
</body>
</html>