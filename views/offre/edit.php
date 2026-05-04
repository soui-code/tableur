<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Modifier une candidature</h1>
    <form action="" method="POST">
        <label for="">Nom de l'entreprise</label>
        <input type="text" name="nom_etps" value="<?php echo $candidature['nom_etps'] ?>"><br>
        <label for="">Date</label>
        <input type="date" name="date" value="<?php echo $candidature['date'] ?>"><br>
        <label for="">Poste</label>
        <input type="text" name="poste" value="<?php echo $candidature['poste'] ?>"><br>
        <label for="">Numéro de téléphone</label>
        <input type="text" name="numero" value="<?php echo $candidature['numero'] ?>"><br>
        <button type="submit">Modifier</button>
    </form>
</body>
</html>