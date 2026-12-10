<h2>Statistiky produktů</h2>

<?php if (empty($statistics)): ?>
    <p>Zatím nemáte žádné produkty.</p>
<?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Produkt</th>
                <th>Jednotka</th>
                <th>Objednané množství</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($statistics as $product): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($product['name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($product['unit']) ?>
                    </td>

                    <td>
                        <?= (int) $product['ordered_quantity'] ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>