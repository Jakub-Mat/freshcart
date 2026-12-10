<?php $csrfToken = $csrfToken ?? "null"; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="mb-0">Moje produkty</h2>
    <a href="index.php?page=supplier-product-new" class="btn btn-success">+ Přidat produkt</a>
</div>

<?php if (empty($products)): ?>
    <div class="alert alert-secondary">Zatím nemáte žádné produkty.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle bg-white">
            <thead class="table-success">
                <tr>
                    <th>Foto</th>
                    <th>Název</th>
                    <th>Cena</th>
                    <th>Stav</th>
                    <th>Akce</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
                                     class="rounded" style="width:60px; height:60px; object-fit:cover">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td>
                            <?= number_format((float) $p['price'], 2, ',', ' ') ?> Kč /
                            <?= htmlspecialchars($p['unit']) ?>
                        </td>
                        <td>
                            <?php if ((int) $p['is_active'] === 1): ?>
                                <span class="badge bg-success">zobrazen</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">skryt</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="index.php?page=supplier-product-edit&amp;id=<?= (int) $p['id'] ?>"
                                   class="btn btn-sm btn-outline-primary">Upravit</a>

                                <form method="post" action="index.php?page=supplier-product-toggle" class="m-0">
                                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                    <?php if ((int) $p['is_active'] === 1): ?>
                                        <input type="hidden" name="active" value="0">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Skrýt</button>
                                    <?php else: ?>
                                        <input type="hidden" name="active" value="1">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Zobrazit</button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>