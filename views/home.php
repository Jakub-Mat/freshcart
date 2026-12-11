<?php
/** @var string $csrfToken $ */
/** @var array  $currentUser $ */
?>

<h2 class="mb-4">Produkty</h2>

<?php $isConsumer = $currentUser && $currentUser['role'] === 'consumer'; ?>

<?php if (empty($products)): ?>
    <p class="text-muted">Zatím tu nejsou žádné produkty.</p>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        <?php foreach ($products as $p): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <?php if (!empty($p['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($p['image']) ?>"
                            alt="<?= htmlspecialchars($p['name']) ?>"
                            class="card-img-top" style="height:180px; object-fit:cover">
                    <?php else: ?>
                        <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted"
                            style="height:180px">Bez fotky</div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($p['description'] ?? '') ?></p>
                        <p class="card-text mb-2">
                            <span class="fs-4 fw-bold text-success">
                                <?= number_format((float) $p['price'], 2, ',', ' ') ?> Kč
                            </span>
                            <span class="small text-muted">/ <?= htmlspecialchars($p['unit']) ?></span>
                        </p>

                        <?php if ($isConsumer): ?>
                            <form method="post" action="index.php?page=cart-add" class="mt-auto">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                <div class="input-group">
                                    <input type="number" name="quantity" value="1" min="1" max="99"
                                        required aria-label="Množství" class="form-control">
                                    <button type="submit" class="btn btn-success">Do košíku</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>