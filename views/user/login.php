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
    <h1>Se connecter</h1>
    <form  method="post">
        <label for="email">Email</label>
        <input type="email" name="email" placeholder="Email">
        <label for="password">Password</label>
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>