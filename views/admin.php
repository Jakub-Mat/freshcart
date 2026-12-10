<h2>Správa uživatelů</h2>

<table>
    <tr>
        <th>Jméno</th>
        <th>Email</th>
        <th>Role</th>
        <th>Stav</th>
        <th>Akce</th>
    </tr>

    <?php foreach (($users ?? []) as $u): ?>
        <tr>
            <td> <?= htmlspecialchars($u['name']) ?></td>
            <td> <?= htmlspecialchars($u['email']) ?></td>
            <td> <?= htmlspecialchars($roleNames[$u['role']] ?? $u['role']) ?></td>

            <?php if ($u['role'] === 'supplier'): ?>
                <td>
                    <?= (int) $u['is_approved'] === 1
                        ? 'Schválen'
                        : 'Čeká na schválení' ?>
                </td>
            <?php else: ?>
                <td>-</td>
            <?php endif; ?>

            <td>
                <a href="index.php?page=admin-user-edit&id=<?= (int) $u['id'] ?>">
                    Upravit
                </a>

                <?php if ($u['role'] === 'supplier'): ?>
                    <form method="post" action="index.php?page=admin-approve">
                        <input type="hidden" name="csrf"
                            value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                        <input type="hidden" name="user_id"
                            value="<?= (int) $u['id'] ?>">

                        <?php if ((int) $u['is_approved'] === 1): ?>
                            <input type="hidden" name="approved" value="0">
                            <button type="submit">Zrušit schválení</button>
                        <?php else: ?>
                            <input type="hidden" name="approved" value="1">
                            <button type="submit">Schválit</button>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </td>
        </tr>

    <?php endforeach; ?>
</table>