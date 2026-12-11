<?php
/** @var string $csrfToken $ */
/** @var array  $user $ */
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-4">Upravit uživatele</h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="index.php?page=admin-user-edit&amp;id=<?= (int) $user['id'] ?>">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Jméno</label>
                        <input type="text" id="name" name="name" class="form-control" maxlength="100" required
                               value="<?= htmlspecialchars($user['name']) ?>">
                    </div>
                    <div class="mb-4">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" id="email" name="email" class="form-control" maxlength="190" required
                               value="<?= htmlspecialchars($user['email']) ?>">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Uložit změny</button>
                        <a href="index.php?page=admin" class="btn btn-outline-secondary">Zpět</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>