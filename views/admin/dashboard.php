<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="<?= BASE_URL ?>/admin/users">Liste des utilisateurs</a>
    <a href="<?= BASE_URL ?>/offre/list">Mes offres</a>
    <a href="<?= BASE_URL ?>/user/profil">Mon profil</a>
    <a href="<?= BASE_URL ?>/user/logout">Déconnexion</a>
     <h1>Admin Dashboard</h1>
     <h2>Historique des connections</h2>
        <table>
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Date de connexion</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['nom']) ?></td>
                        <td><?= htmlspecialchars($user['der_conx']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
</body>
</html>