<h2>Produkty</h2>

<?php $isConsumer = $currentUser && $currentUser['role'] === 'consumer'; ?>

<?php if (empty($products)): ?>
    <p>Zatím tu nejsou žádné produkty.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Foto</th>
            <th>Název</th>
            <th>Cena</th>
            <?php if ($isConsumer): ?>
                <th>Košík</th>
            <?php endif; ?>
        </tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td>
                    <?php if (!empty($p['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" width="60">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td>
                    <?= number_format((float) $p['price'], 2, ',', ' ') ?> Kč /
                    <?= htmlspecialchars($p['unit']) ?>
                </td>
                <?php if ($isConsumer): ?>
                    <td>
                        <form method="post" action="index.php?page=cart-add">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                            <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                            <input type="number" name="quantity" value="1" min="1" max="99" required aria-label="Množství">
                            <button type="submit">Do košíku</button>
                        </form>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>