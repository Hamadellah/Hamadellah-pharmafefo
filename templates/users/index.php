<!-- Users list (admin). -->
<?php $me = currentUser(); ?>
<div class="page-head">
    <h2 class="h5 mb-0"><i class="bi bi-people"></i> Gestion des utilisateurs</h2>
    <a href="/users/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Nouvel utilisateur</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Cree le</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucun utilisateur.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($user->getFullName()) ?></td>
                            <td><?= e($user->getEmail()) ?></td>
                            <td><span class="badge bg-primary"><?= e($user->getRole()) ?></span></td>
                            <td class="text-muted"><?= e($user->getCreatedAt() ?? '-') ?></td>
                            <td class="text-end">
                                <a href="/users/edit?id=<?= e((string) $user->getId()) ?>"
                                   class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <?php if ((int) $user->getId() !== (int) $me['id']): ?>
                                    <form method="post" action="/users/delete" class="d-inline"
                                          onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= e((string) $user->getId()) ?>">
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
