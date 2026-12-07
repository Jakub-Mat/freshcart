<h2>Produkty</h2>

<?php if (empty($products)): ?>
    <p>Zatím tu nejsou žádné produkty.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Foto</th>
            <th>Název</th>
            <th>Cena</th>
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
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>