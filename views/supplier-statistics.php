<h2 class="mb-4">Statistiky produktů</h2>

<?php if (empty($statistics)): ?>
    <div class="alert alert-secondary">Zatím nemáte žádné produkty.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle bg-white">
            <thead class="table-success">
                <tr>
                    <th>Produkt</th>
                    <th>Jednotka</th>
                    <th class="text-end">Objednané množství</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($statistics as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['unit']) ?></td>
                        <td class="text-end"><?= (int) $product['ordered_quantity'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>