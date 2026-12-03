<h2>Produkty</h2>

<?php if (empty($products)): ?>
    <p>Zatím tu nejsou žádné produkty.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Název</th>
            <th>Cena</th>
        </tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td>
                    <?= number_format((float) $p['price'], 2, ',', ' ') ?> Kč /
                    <?= htmlspecialchars($p['unit']) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>