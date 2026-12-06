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
                <td><?=  (int) $u['is_approved'] === 1 ? 'schválen' : 'Čeká na schválení'?></td>
                <td>
                    <form method="post" action="index.php?page=admin-approve">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                        <input type="hidden" name="user_id" value="<?= htmlspecialchars((string) $u['id']) ?>">
                        <?php if ((int) $u["is_approved"] === 1) : ?>
                            <input type="hidden" name="approved" value="0">
                            <button type="submit"> Zrušit schválení </button>
                        <?php else: ?>
                            <input type="hidden" name="approved" value="1">
                            <button type="submit"> Schválit </button>
                        <?php endif; ?>
                    </form>
                </td>
            <?php else: ?>
                <td>-</td>
                <td></td>
            <?php endif; ?>
        </tr>

        <?php endforeach; ?>
</table>