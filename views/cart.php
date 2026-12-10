<h2>Košík</h2>

<?php if (empty($lines)): ?>
    <p>Košík je prázdný. <a href="index.php?page=home">Vybrat produkty</a></p>
<?php else: ?>
    <table>
        <tr>
            <th>Foto</th>
            <th>Produkt</th>
            <th>Dodavatel</th>
            <th>Cena</th>
            <th>Množství</th>
            <th>Mezisoučet</th>
        </tr>
        <?php foreach ($lines as $line): ?>
            <?php $p = $line['product']; ?>
            <tr>
                <td>
                    <?php if (!empty($p['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" width="60">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['supplier_name']) ?></td>
                <td>
                    <?= number_format((float) $p['price'], 2, ',', ' ') ?> Kč /
                    <?= htmlspecialchars($p['unit']) ?>
                </td>
                <td>
                    <form method="post" action="index.php?page=cart-update">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                        <input type="number" name="quantity" value="<?= (int) $line['quantity'] ?>"
                            min="0" max="<?= (int) $maxQuantity ?>" required aria-label="Množství">
                        <button type="submit" name="action" value="update">Změnit</button>
                        <button type="submit" name="action" value="remove">Odebrat</button>
                    </form>
                </td>
                <td><?= number_format($line['subtotal'], 2, ',', ' ') ?> Kč</td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="5">Celkem</th>
            <th><?= number_format($total, 2, ',', ' ') ?> Kč</th>
        </tr>
    </table>
    <form method="post" action="index.php?page=order-create">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <button type="submit">Odeslat objednávku</button>
    </form>
<?php endif; ?>