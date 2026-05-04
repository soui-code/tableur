<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Modifier le profil</h1>
    <form action="edit" method="post">
        <label for="nom">Nom</label>
        <input type="text" name="nom" value="<?php echo $user['nom'] ?>">
        <label for="email">Email</label>
        <input type="email" name="email" value="<?php echo $user['email'] ?>">
        <label for="password">Password</label>
        <input type="password" name="password">
        <label for="domaine">Domaine</label>
        <input type="text" name="domaine" value="<?php echo $user['domaine'] ?>">
        <button type="submit">Modifier</button>
    </form>
</body>
</html>