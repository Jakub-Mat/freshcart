<h2>Moje objednávky</h2>

<?php if (empty($orders)): ?>
    <p>Zatím jste nic neobjednali. <a href="index.php?page=home">Vybrat produkty</a></p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <h3>
            Objednávka č. <?= (int) $order['id'] ?>
            ze dne <?= htmlspecialchars(date('j. n. Y H:i', strtotime($order['created_at']))) ?>
        </h3>
        <p>
            Dodavatel: <?= htmlspecialchars($order['supplier_name']) ?><br>
            Stav: <?= $order['status'] === 'done' ? 'Vyřízeno' : 'Čeká na vyřízení' ?>
        </p>
        <table>
            <tr>
                <th>Produkt</th>
                <th>Cena</th>
                <th>Množství</th>
                <th>Mezisoučet</th>
            </tr>
            <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td>
                        <?= number_format((float) $item['unit_price'], 2, ',', ' ') ?> Kč /
                        <?= htmlspecialchars($item['unit']) ?>
                    </td>
                    <td><?= (int) $item['quantity'] ?></td>
                    <td><?= number_format($item['subtotal'], 2, ',', ' ') ?> Kč</td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="3">Celkem</th>
                <th><?= number_format($order['total'], 2, ',', ' ') ?> Kč</th>
            </tr>
        </table>
    <?php endforeach; ?>
<?php endif; ?>