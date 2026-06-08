<!-- Products list with a search bar. -->
<?php $role = currentUser()['role']; ?>

<div class="page-head">
    <form class="d-flex" method="get" action="/products" style="max-width: 360px;">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control" placeholder="Rechercher un produit..."
                   value="<?= e($search) ?>">
            <button class="btn btn-primary" type="submit">Chercher</button>
        </div>
    </form>

    <?php if ($role === 'PREPARATEUR' || $role === 'ADMIN'): ?>
        <a href="/products/create" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Nouveau produit
        </a>
    <?php endif; ?>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Reference</th>
                    <th>Categorie</th>
                    <th>Description</th>
                    <?php if ($role === 'ADMIN'): ?><th class="text-end">Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucun produit trouve.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($product->getName()) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($product->getReference()) ?></span></td>
                            <td><?= e($product->getCategory() ?? '-') ?></td>
                            <td class="text-muted"><?= e($product->getDescription() ?? '-') ?></td>
                            <?php if ($role === 'ADMIN'): ?>
                                <td class="text-end">
                                    <a href="/products/edit?id=<?= e((string) $product->getId()) ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="post" action="/products/delete" class="d-inline"
                                          onsubmit="return confirm('Supprimer ce produit ?');">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= e((string) $product->getId()) ?>">
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
