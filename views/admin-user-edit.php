<h2>Upravit uživatele</h2>

<?php if (!empty($errors)): ?>
    <div class="errors">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="index.php?page=admin-user-edit&id=<?= (int) $user['id'] ?>">

    <input
        type="hidden"
        name="csrf"
        value="<?= htmlspecialchars($csrfToken ?? '') ?>"
    >

    <label for="name">Jméno:</label>
    <input
        type="text"
        id="name"
        name="name"
        maxlength="100"
        value="<?= htmlspecialchars($user['name']) ?>"
        required
    >

    <label for="email">E-mail:</label>
    <input
        type="email"
        id="email"
        name="email"
        maxlength="190"
        value="<?= htmlspecialchars($user['email']) ?>"
        required
    >

    <button type="submit">Uložit změny</button>

    <a href="index.php?page=admin">Zpět na správu uživatelů</a>
</form>