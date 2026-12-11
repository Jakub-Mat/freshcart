<?php
/** @var string $csrfToken */ 
/** @var array $old */ 
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-4">Registrace</h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="index.php?page=register" class="auth-form">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Jméno / název firmy</label>
                        <input type="text" id="name" name="name" class="form-control" maxlength="100" required
                            value="<?= htmlspecialchars($old['name']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" id="email" name="email" class="form-control" maxlength="190" required
                            value="<?= htmlspecialchars($old['email']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Heslo (8 až 72 znaků)</label>
                        <input type="password" id="password" name="password" class="form-control"
                            minlength="8" maxlength="72" required>
                    </div>
                    <div class="mb-3">
                        <label for="password2" class="form-label">Heslo znovu</label>
                        <input type="password" id="password2" name="password2" class="form-control"
                            minlength="8" maxlength="72" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Registruji se jako</label>
                        <select id="role" name="role" class="form-select">
                            <option value="consumer" <?= $old['role'] === 'consumer' ? 'selected' : '' ?>>
                                Konzument (nakupuji)
                            </option>
                            <option value="supplier" <?= $old['role'] === 'supplier' ? 'selected' : '' ?>>
                                Dodavatel (prodávám, vyžaduje schválení)
                            </option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Registrovat</button>
                </form>
            </div>
        </div>
    </div>
</div>