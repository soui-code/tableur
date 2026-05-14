<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Liste des utilisateurs </h1>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Domaine</th>
                <th>Date de dernière connexion</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['nom'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><?= $user['domaine'] ?></td>
                <td><?= $user['der_conx'] ?></td>
                <td>
                    <a href="/tableur/admin/delete/<?= $user['id_user'] ?>">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>