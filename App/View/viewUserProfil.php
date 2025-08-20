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
        <h2> Profil utilisateur</h2>
        <p>Nom : <?= $user->getFirstname() ?> </p>
        <p>Prénom : <?= $user->getLastname() ?> </p>
        <p>Email : <?= $user->getEmail() ?> </p>
        <a href="/task/password/update"><button>Changer le mot de passe</button></a>
    </article>    
    
    </main>
</body>

</html>