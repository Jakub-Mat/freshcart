<h2><?= htmlspecialchars($title) ?></h2>

<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($formAction) ?>" enctype="multipart/form-data">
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
    <p>
        <label>Obrázek (JPG, PNG nebo WebP, max. 2 MB)<br>
            <?php if (!empty($currentImage)): ?>
                <img src="uploads/<?= htmlspecialchars($currentImage) ?>" alt="Současný obrázek" width="100"><br>
            <?php endif; ?>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </label>
    </p>

    <button type="submit">Uložit</button>
    <a href="index.php?page=supplier">Zrušit</a>
</form>