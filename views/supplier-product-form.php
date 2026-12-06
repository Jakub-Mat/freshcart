<h2><?= htmlspecialchars($title) ?></h2>

<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($formAction) ?>">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

    <p>
        <label>Název<br>
            <input type="text" name="name" maxlength="150" required
                   value="<?= htmlspecialchars($old['name']) ?>">
        </label>
    </p>
    <p>
        <label>Popis<br>
            <textarea name="description" rows="4" maxlength="2000"><?= htmlspecialchars($old['description']) ?></textarea>
        </label>
    </p>
    <p>
        <label>Cena (Kč)<br>
            <input type="text" name="price" inputmode="decimal" required
                   value="<?= htmlspecialchars($old['price']) ?>">
        </label>
    </p>
    <p>
        <label>Jednotka<br>
            <select name="unit">
                <?php foreach ($units as $unit): ?>
                    <option value="<?= htmlspecialchars($unit) ?>" <?= $old['unit'] === $unit ? 'selected' : '' ?>>
                        <?= htmlspecialchars($unit) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </p>
    <button type="submit">Uložit</button>
    <a href="index.php?page=supplier">Zrušit</a>
</form>