<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User</title>
</head>
<body>
    <h3> <?= $user['nom'] ?> </h3>
    <h3> <?= $user['domaine'] ?> </h3>
    <a href="<?= BASE_URL ?>/offre/create">Ajouter une candidature</a>
    <a href="<?= BASE_URL ?>/user/profil">Voir mon profil</a>
    <h1>Liste de mes candidatures</h1>
  <table>
       <tr>
            <th>Nom entreprise</th>
            <th>Date</th>
            <th>Poste</th>
            <th>Numero</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
      <?php foreach($offres as $offre): ?>
          <tr>
              <td><?php echo $offre['nom_etps'] ?></td>
              <td><?php echo $offre['date'] ?></td>
              <td><?php echo $offre['poste'] ?></td>
              <td><?php echo $offre['numero'] ?></td>
              <td><?php echo $offre['statut'] ?></td>
              <td>
                  <a href="<?= BASE_URL ?>/offre/edit/<?php echo $offre['id_offre'] ?>">Modifier</a>
                  <a href="<?= BASE_URL ?>/offre/delete/<?php echo $offre['id_offre'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette candidature ?');">Supprimer</a>
              </td>
          </tr> 
      <?php endforeach?>
  </table>
</body>
</html>