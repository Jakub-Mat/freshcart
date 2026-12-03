<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'FreshCart') ?> | FreshCart</title>
</head>
<body>
    <header>
        <h1>FreshCart</h1>
        <nav>
            <a href="index.php?page=home">Produkty</a>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>

    <footer>
        <p>&copy; FreshCart</p>
    </footer>
</body>
</html>