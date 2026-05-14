<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une candidature</title>
</head>
<body>
    <h1>Ajouter un candidature</h1>
    <form action="" method="POST">
        <label for="">Nom de l'entreprise</label>
        <input type="text" name="nom_etps"><br>
        <label for="">Date</label>
        <input type="date" name="date"><br>
        <label for="">numero</label>
        <input type="text" name="numero"><br>
        <label for="">Post</label>
        <input type="text" name="poste"><br>
        <button type="submit">Ajouter</button>
    </form>
    <a href="<?= BASE_URL ?>/offre/list">Retour à la liste</a>
</body>
</html>