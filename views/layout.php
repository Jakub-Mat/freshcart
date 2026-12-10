<?php $currentUser = $currentUser ?? null; ?>
<?php $csrfToken = $csrfToken ?? "null"; ?>
<?php $flash = $flash ?? false; ?>
<?php $content = $content ?? "null"; ?>
<?php $cartCount = $cartCount ?? 0; ?>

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
            <a href="index.php?page=about">O nás</a>

            <!-- když jsi admin -->
            <?php if ($currentUser && $currentUser['role'] === 'admin'): ?>
                <a href="index.php?page=admin">Správa uživatelů</a>
            <?php endif; ?>

            <!-- když jsi dodavatel -->
            <?php if ($currentUser && $currentUser['role'] === 'supplier'): ?>
                <a href="index.php?page=supplier">Moje produkty</a>
                <a href="index.php?page=supplier-orders">Objednávky</a>
                <a href="index.php?page=supplier-statistics">Statistiky</a>
            <?php endif; ?>

            <!-- Když jsi zákazník -->
            <?php if ($currentUser && $currentUser['role'] === 'consumer'): ?>
                <a href="index.php?page=cart">Košík (<?= (int) $cartCount ?>)</a>
                <a href="index.php?page=orders">Moje objednávky</a>
            <?php endif; ?>

            <?php if ($currentUser): ?>
                <span>
                    Přihlášen: <?= htmlspecialchars($currentUser['name']) ?>
                    (<?= htmlspecialchars($roleNames[$currentUser['role']] ?? '') ?>)
                </span>
                <form method="post" action="index.php?page=logout" style="display:inline">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                    <button type="submit">Odhlásit</button>
                </form>
            <?php else: ?>
                <a href="index.php?page=login">Přihlášení</a>
                <a href="index.php?page=register">Registrace</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if ($flash): ?>
        <p><?= htmlspecialchars($flash) ?></p>
    <?php endif; ?>

    <main>
        <?= $content ?>
    </main>

    <footer>
        <p>&copy; FreshCart</p>
    </footer>
</body>

</html>