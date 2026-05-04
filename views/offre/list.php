<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste - candidature</title>
</head>
<body>
    <h1>Liste de mes candidatures</h1>
  <table>
       <tr>
            <th>Nom entreprise</th>
            <th>Date</th>
            <th>Poste</th>
            <th>Numero</th>
        </tr>
      <?php foreach($offres as $offre): ?>
          <tr>
              <th><?php echo $offre['nom_etps'] ?></th>
              <th><?php echo $offre['date'] ?></th>
              <th><?php echo $offre['poste'] ?></th>
              <th><?php echo $offre['numero'] ?></th>
          </tr> 
      <?php endforeach?>
  </table>
</body>
</html>