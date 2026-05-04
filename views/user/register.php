<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if(isset($error)): ?>
        <p style="color:red"><?php echo $error ?></p>
    <?php endif; ?>
    <h1>S'incrire</h1>
    <form  method="post">
        <label for="name">Nom</label>
        <input type="text" name="nom" placeholder="Nom" required>
        <label for="email">Email</label>
        <input type="email" name="email" placeholder="Email" required>
        <label for="password">Password</label> 
        <input type="password" name="password" placeholder="Password" required>
        <label for="domaine">Domaine</label>
        <input type="text" name="domaine" placeholder="Domaine" required>
        <button type="submit">S'inscrire</button>
    </form>
</body>
</html>