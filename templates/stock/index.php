<!-- Stock batches list with search + status filter. -->
<?php $role = currentUser()['role']; ?>

<div class="page-head">
    <form class="d-flex gap-2 flex-wrap" method="get" action="/stock">
        <div class="input-group" style="max-width: 280px;">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control" placeholder="Produit ou lot..."
                   value="<?= e($search) ?>">
        </div>
        <select name="status" class="form-select" style="max-width: 180px;">
            <option value="">Tous les etats</option>
            <option value="ACTIVE"   <?= $status === 'ACTIVE' ? 'selected' : '' ?>>Actif</option>
            <option value="EXPIRED"  <?= $status === 'EXPIRED' ? 'selected' : '' ?>>Expire</option>
            <option value="RETURNED" <?= $status === 'RETURNED' ? 'selected' : '' ?>>Retourne</option>
            <option value="EMPTY"    <?= $status === 'EMPTY' ? 'selected' : '' ?>>Vide</option>
        </select>
        <button class="btn btn-primary" type="submit">Filtrer</button>
    </form>

    <?php if ($role === 'PREPARATEUR' || $role === 'ADMIN'): ?>
        <div class="d-flex gap-2">
            <a href="/stock/batch/create" class="btn btn-success"><i class="bi bi-plus-lg"></i> Nouveau lot</a>
            <a href="/stock/entry" class="btn btn-outline-primary"><i class="bi bi-box-arrow-in-down"></i> Entree</a>
            <a href="/stock/exit" class="btn btn-outline-danger"><i class="bi bi-box-arrow-up"></i> Sortie (FEFO)</a>
        </div>
    <?php endif; ?>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Lot</th>
                    <th>Quantite</th>
                    <th>Peremption</th>
                    <th>Etat</th>
                    <th>Alerte</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($batches)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Aucun lot trouve.</td></tr>
                <?php else: ?>
                    <?php foreach ($batches as $batch): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($batch['product_name']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($batch['batch_number']) ?></span></td>
                            <td><?= e((string) $batch['quantity']) ?></td>
                            <td><?= e($batch['expiry_date']) ?></td>
                            <td><span class="badge bg-secondary"><?= e($batch['status']) ?></span></td>
                            <td><?= alertBadge($batch['expiry_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
