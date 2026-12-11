<?php
/** @var string $csrfToken */ 
?>

<h2 class="mb-4">Objednávky od zákazníků</h2>

<?php if (empty($orders)): ?>
    <div class="alert alert-secondary">Zatím nemáte žádné objednávky.</div>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>Objednávka č. <?= (int) $order['id'] ?></strong>
                    <span class="text-muted">
                        ze dne <?= htmlspecialchars(date('j. n. Y H:i', strtotime($order['created_at']))) ?>
                    </span>
                </div>
                <?php if ($order['status'] === 'done'): ?>
                    <span class="badge bg-success">Vyřízeno</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark">Čeká na vyřízení</span>
                <?php endif; ?>
            </div>

            <div class="card-body">
                <p class="mb-3">Zákazník: <strong><?= htmlspecialchars($order['consumer_name']) ?></strong></p>

                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Produkt</th>
                                <th>Cena</th>
                                <th>Množství</th>
                                <th class="text-end">Mezisoučet</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                                    <td>
                                        <?= number_format((float) $item['unit_price'], 2, ',', ' ') ?> Kč /
                                        <?= htmlspecialchars($item['unit']) ?>
                                    </td>
                                    <td><?= (int) $item['quantity'] ?></td>
                                    <td class="text-end"><?= number_format($item['subtotal'], 2, ',', ' ') ?> Kč</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Celkem</th>
                                <th class="text-end"><?= number_format($order['total'], 2, ',', ' ') ?> Kč</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <?php if ($order['status'] === 'pending'): ?>
                    <form method="post" action="index.php?page=supplier-order-complete" class="text-end">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                        <button type="submit" class="btn btn-success">Potvrdit jako vyřízenou</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>