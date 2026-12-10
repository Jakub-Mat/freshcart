<h2>Objednávky od zákazníků</h2>

<?php if (empty($orders)): ?>
    <p>Zatím nemáte žádné objednávky.</p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <h3>
            Objednávka č. <?= (int) $order['id'] ?>
            ze dne <?= htmlspecialchars(date('j. n. Y H:i', strtotime($order['created_at']))) ?>
        </h3>

        <p>
            Zákazník: <?= htmlspecialchars($order['consumer_name']) ?><br>

            <?php if ($order['status'] === 'done'): ?>
                <strong class="status-done">
                    Vyřízeno
                </strong>
            <?php else: ?>
                <strong class="status-pending">
                    Čeká na vyřízení
                </strong>
            <?php endif; ?>
        </p>

        <?php if ($order['status'] === 'pending'): ?>
            <form method="POST" action="index.php?page=supplier-order-complete">

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= htmlspecialchars($csrfToken) ?>">

                <input
                    type="hidden"
                    name="order_id"
                    value="<?= (int) $order['id'] ?>">

                <button type="submit">
                    Potvrdit jako vyřízenou
                </button>

            </form>
        <?php endif; ?>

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