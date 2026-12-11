<h2 class="mb-4">Superadmin – správa uživatelů</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h3 class="h5">Přidat uživatele</h3>
        <form method="post" action="index.php?page=superadmin-create-user" class="row g-3">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
            <div class="col-md-3">
                <label for="new-name" class="form-label">Jméno</label>
                <input type="text" id="new-name" name="name" class="form-control" maxlength="100" required>
            </div>
            <div class="col-md-3">
                <label for="new-email" class="form-label">E-mail</label>
                <input type="email" id="new-email" name="email" class="form-control" maxlength="190" required>
            </div>
            <div class="col-md-2">
                <label for="new-password" class="form-label">Heslo</label>
                <input type="password" id="new-password" name="password" class="form-control"
                       minlength="8" maxlength="72" autocomplete="new-password" required>
            </div>
            <div class="col-md-2">
                <label for="new-role" class="form-label">Role</label>
                <select id="new-role" name="role" class="form-select" required>
                    <option value="consumer">Konzument</option>
                    <option value="supplier">Dodavatel</option>
                    <option value="admin">Administrátor</option>
                    <option value="superadmin">Superadmin</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-success">Vytvořit účet</button>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle bg-white">
        <thead class="table-success">
            <tr>
                <th>Jméno a e-mail</th>
                <th>Role</th>
                <th>Změnit roli</th>
                <th>Resetovat heslo</th>
                <th>Odebrat</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($users ?? []) as $user): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($user['name']) ?><br>
                        <small><?= htmlspecialchars($user['email']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($roleNames[$user['role']] ?? $user['role']) ?></td>
                    <td>
                        <form method="post" action="index.php?page=superadmin-update-role" class="d-flex gap-2">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                            <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                            <select name="role" class="form-select form-select-sm" aria-label="Nová role">
                                <?php foreach ([
                                    'consumer' => 'Konzument',
                                    'supplier' => 'Dodavatel',
                                    'admin' => 'Administrátor',
                                    'superadmin' => 'Superadmin',
                                ] as $role => $label): ?>
                                    <option value="<?= htmlspecialchars($role) ?>"
                                        <?= $user['role'] === $role ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Uložit</button>
                        </form>
                    </td>
                    <td>
                        <form method="post" action="index.php?page=superadmin-reset-password" class="d-flex flex-column gap-1">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                            <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                            <input type="password" name="password" class="form-control form-control-sm"
                                   minlength="8" maxlength="72" autocomplete="new-password"
                                   placeholder="Nové heslo" required>
                            <input type="password" name="password_confirmation" class="form-control form-control-sm"
                                   minlength="8" maxlength="72" autocomplete="new-password"
                                   placeholder="Zopakovat heslo" required>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Nastavit heslo</button>
                        </form>
                    </td>
                    <td>
                        <form method="post" action="index.php?page=superadmin-delete-user" class="m-0"
                              onsubmit="return confirm('Opravdu odebrat tohoto uživatele? Smazány budou také související objednávky a produkty.');">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                            <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Odebrat</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
