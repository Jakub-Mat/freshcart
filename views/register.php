<h2>Registrace</h2>

<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="index.php?page=register">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

    <p>
        <label>Jméno / název firmy<br>
            <input type="text" name="name" maxlength="100" required
                   value="<?= htmlspecialchars($old['name']) ?>">
        </label>
    </p>
    <p>
        <label>E-mail<br>
            <input type="email" name="email" maxlength="190" required
                   value="<?= htmlspecialchars($old['email']) ?>">
        </label>
    </p>
    <p>
        <label>Heslo (8 až 72 znaků)<br>
            <input type="password" name="password" minlength="8" maxlength="72" required>
        </label>
    </p>
    <p>
        <label>Heslo znovu<br>
            <input type="password" name="password2" minlength="8" maxlength="72" required>
        </label>
    </p>
    <p>
        <label>Registruji se jako<br>
            <select name="role">
                <option value="consumer" <?= $old['role'] === 'consumer' ? 'selected' : '' ?>>
                    Konzument (nakupuji)
                </option>
                <option value="supplier" <?= $old['role'] === 'supplier' ? 'selected' : '' ?>>
                    Dodavatel (prodávám, vyžaduje schválení)
                </option>
            </select>
        </label>
    </p>
    <button type="submit">Registrovat</button>
</form>