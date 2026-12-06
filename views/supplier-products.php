<?php $csrfToken = $csrfToken ?? "null"; ?>

<h2>Moje produkty</h2>

<p><a href="index.php?page=supplier-product-new">+ Přidat produkt</a></p>

<?php if (empty($products)): ?>
    <p>Zatím nemáte žádné produkty.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Název</th>
            <th>Cena</th>
            <th>Stav</th>
            <th>Akce</th>
        </tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td>
                    <?= number_format((float) $p['price'], 2, ',', ' ') ?> Kč /
                    <?= htmlspecialchars($p['unit']) ?>
                </td>
                <td><?= (int) $p['is_active'] === 1 ? 'zobrazen' : 'skryt' ?></td>
                <td>
                    <a href="index.php?page=supplier-product-edit&amp;id=<?= (int) $p['id'] ?>">Upravit</a>

                    <form method="post" action="index.php?page=supplier-product-toggle" style="display:inline">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                        <?php if ((int) $p['is_active'] === 1): ?>
                            <input type="hidden" name="active" value="0">
                            <button type="submit">Skrýt</button>
                        <?php else: ?>
                            <input type="hidden" name="active" value="1">
                            <button type="submit">Zobrazit</button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>