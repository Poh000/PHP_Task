<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/style/main.css">
    <link rel="stylesheet" href="../public/style/pico.min.css">
    <script src="../public/script/main.js"></script>
    <title>Category</title>
</head>

<body>
    <header class="container-fluid">
        <?php include "App/View/components/navbar.php"; ?>
    </header>
    <main class="container-fluid">
    <article>
        <form method="post">
            <input type="text" name="ancienmdp" placeholder="Ancien Mot de passe">
            <input type="text" name="nouveaumdp" placeholder="Nouveau Mot de passe">
            <button type="submit"  name="update">Modifier</button>
        </form>
        <p class="error"><?= $message ?></p>
    </article>    
    
    </main>
</body>

</html>