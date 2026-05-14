<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="<?= BASE_URL ?>/offre/create">Ajouter une nouvelle candidature</a>
    <a href="<?= BASE_URL ?>/offre/list">suivre mes candidatures</a>
    <a href="<?= BASE_URL ?>/user/logout">Déconnexion</a>
    <h1>Profil</h1>
    <p>Nom : <?php echo $user['nom'] ?></p>
    <p>Email : <?php echo $user['email'] ?></p>
    <p>Domaine : <?php echo $user['domaine'] ?></p>
    <a href="<?= BASE_URL ?>/user/edit">Modifier le profil</a>
</body>
</html>