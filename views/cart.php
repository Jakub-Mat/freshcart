<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
    <h2 class="mb-0">Košík</h2>
    <?php if (!empty($lines)): ?>
        <form method="post" action="index.php?page=cart-clear" class="m-0">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <button type="submit" class="btn btn-danger">Odebrat vše</button>
        </form>
    <?php endif; ?>
</div>

<?php if (empty($lines)): ?>
    <div class="alert alert-secondary">
        Košík je prázdný. <a href="index.php?page=home" class="alert-link">Vybrat produkty</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle bg-white">
            <thead class="table-success">
                <tr>
                    <th>Foto</th>
                    <th>Produkt</th>
                    <th>Dodavatel</th>
                    <th>Cena</th>
                    <th>Množství</th>
                    <th class="text-end">Mezisoučet</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lines as $line): ?>
                    <?php $p = $line['product']; ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
                                    class="rounded" style="width:60px; height:60px; object-fit:cover">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= htmlspecialchars($p['supplier_name']) ?></td>
                        <td>
                            <?= number_format((float) $p['price'], 2, ',', ' ') ?> Kč /
                            <?= htmlspecialchars($p['unit']) ?>
                        </td>
                        <td>
                            <form method="post" action="index.php?page=cart-update" class="d-flex gap-1">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                <input type="number" name="quantity" value="<?= (int) $line['quantity'] ?>"
                                    min="0" max="<?= (int) $maxQuantity ?>" required aria-label="Množství"
                                    class="form-control form-control-sm" style="width:80px">
                                <button type="submit" name="action" value="update" class="btn btn-sm btn-success">Změnit</button>
                                <button type="submit" name="action" value="remove" class="btn btn-sm btn-danger">Odebrat</button>
                            </form>
                        </td>
                        <td class="text-end"><?= number_format($line['subtotal'], 2, ',', ' ') ?> Kč</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Celkem</th>
                    <th class="text-end"><?= number_format($total, 2, ',', ' ') ?> Kč</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <form method="post" action="index.php?page=order-create" class="text-end">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
        <button type="submit" class="btn btn-success btn-lg">Odeslat objednávku</button>
    </form>
<?php endif; ?>