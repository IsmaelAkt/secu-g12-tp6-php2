<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="small">
    <form action="deletePerson.php" method="post">
        <label>ID: <input type="number" name="id" min="1" required></label>
        <div class="actions">
            <button type="submit" class="btn primary">Supprimer</button>
            <a class="btn primary" href="index.php">Annuler</a>
        </div>
    </form>
</main>
</body>
</html>