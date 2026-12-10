<h2 class="mb-4">Správa uživatelů</h2>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle bg-white">
        <thead class="table-success">
            <tr>
                <th>Jméno</th>
                <th>E-mail</th>
                <th>Role</th>
                <th>Stav</th>
                <th>Akce</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($users ?? []) as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($roleNames[$u['role']] ?? $u['role']) ?></td>

                    <td>
                        <?php if ($u['role'] === 'supplier'): ?>
                            <?php if ((int) $u['is_approved'] === 1): ?>
                                <span class="badge bg-success">Schválen</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Čeká na schválení</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            <a href="index.php?page=admin-user-edit&amp;id=<?= (int) $u['id'] ?>"
                               class="btn btn-sm btn-outline-primary">Upravit</a>

                            <?php if ($u['role'] === 'supplier'): ?>
                                <form method="post" action="index.php?page=admin-approve" class="m-0">
                                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                                    <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">

                                    <?php if ((int) $u['is_approved'] === 1): ?>
                                        <input type="hidden" name="approved" value="0">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Zrušit schválení</button>
                                    <?php else: ?>
                                        <input type="hidden" name="approved" value="1">
                                        <button type="submit" class="btn btn-sm btn-success">Schválit</button>
                                    <?php endif; ?>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>