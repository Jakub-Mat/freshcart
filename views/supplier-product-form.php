<?php
/** @var string $csrfToken */ 
/** @var string $title */ 
/** @var string $formAction */ 
/** @var array $old */ 
/** @var array $units */ 

?>

<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-4"><?= htmlspecialchars($title) ?></h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= htmlspecialchars($formAction) ?>" enctype="multipart/form-data">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Název</label>
                        <input type="text" id="name" name="name" class="form-control" maxlength="150" required
                            value="<?= htmlspecialchars($old['name']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Popis</label>
                        <textarea id="description" name="description" class="form-control" rows="4"
                            maxlength="2000"><?= htmlspecialchars($old['description']) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-6 mb-3">
                            <label for="price" class="form-label">Cena (Kč)</label>
                            <input type="text" id="price" name="price" class="form-control" inputmode="decimal" required
                                value="<?= htmlspecialchars($old['price']) ?>">
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label for="unit" class="form-label">Jednotka</label>
                            <select id="unit" name="unit" class="form-select">
                                <?php foreach ($units as $unit): ?>
                                    <option value="<?= htmlspecialchars($unit) ?>" <?= $old['unit'] === $unit ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($unit) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="image" class="form-label">Obrázek (JPG, PNG nebo WebP, max. 2 MB)</label>
                        <?php if (!empty($currentImage)): ?>
                            <div class="mb-2">
                                <img src="uploads/<?= htmlspecialchars($currentImage) ?>" alt="Současný obrázek"
                                    class="rounded" style="width:100px; height:100px; object-fit:cover">
                            </div>
                        <?php endif; ?>
                        <input type="file" id="image" name="image" class="form-control"
                            accept="image/jpeg,image/png,image/webp">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Uložit</button>
                        <a href="index.php?page=supplier" class="btn btn-outline-secondary">Zrušit</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>