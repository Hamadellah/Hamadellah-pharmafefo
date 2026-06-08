<!-- Supplier returns: form + list (pharmacien). -->
<div class="row g-3">
    <!-- Form -->
    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3"><i class="bi bi-arrow-return-left"></i> Nouveau retour fournisseur</h2>
                <form method="post" action="/alerts/return">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Lot *</label>
                        <select name="batch_id" class="form-select" required>
                            <option value="">-- Choisir un lot --</option>
                            <?php foreach ($batches as $batch): ?>
                                <option value="<?= e((string) $batch['id']) ?>">
                                    <?= e($batch['product_name']) ?> - <?= e($batch['batch_number']) ?>
                                    (stock: <?= e((string) $batch['quantity']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantite retournee *</label>
                        <input type="number" name="quantity" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motif</label>
                        <input type="text" name="reason" class="form-control" placeholder="Produit expire...">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer le retour</button>
                </form>
            </div>
        </div>
    </div>

    <!-- List -->
    <div class="col-12 col-lg-7">
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Produit</th>
                            <th>Lot</th>
                            <th>Quantite</th>
                            <th>Motif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($returns)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Aucun retour enregistre.</td></tr>
                        <?php else: ?>
                            <?php foreach ($returns as $r): ?>
                                <tr>
                                    <td class="text-muted"><?= e($r['created_at']) ?></td>
                                    <td><?= e($r['product_name']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= e($r['batch_number']) ?></span></td>
                                    <td><?= e((string) $r['quantity']) ?></td>
                                    <td class="text-muted"><?= e($r['reason'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
