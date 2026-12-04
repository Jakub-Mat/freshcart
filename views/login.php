<h2>Přihlášení</h2>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="index.php?page=login">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

    <p>
        <label>E-mail<br>
            <input type="email" name="email" required
                   value="<?= htmlspecialchars($email) ?>">
        </label>
    </p>
    <p>
        <label>Heslo<br>
            <input type="password" name="password" required>
        </label>
    </p>
    <button type="submit">Přihlásit</button>
</form>