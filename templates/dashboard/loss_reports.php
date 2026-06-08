<!-- Loss reports: form + list (admin). -->
<div class="row g-3">
    <!-- Summary + form -->
    <div class="col-12 col-lg-5">
        <div class="stat-card mb-3">
            <div class="stat-icon bg-icon-purple"><i class="bi bi-graph-down"></i></div>
            <div>
                <div class="stat-value"><?= e((string) $monthlyLoss) ?></div>
                <div class="stat-label">Quantite perdue ce mois</div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3"><i class="bi bi-plus-circle"></i> Nouveau rapport de perte</h2>
                <form method="post" action="/reports/loss/store">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Lot *</label>
                        <select name="batch_id" class="form-select" required>
                            <option value="">-- Choisir un lot --</option>
                            <?php foreach ($batches as $batch): ?>
                                <option value="<?= e((string) $batch['id']) ?>">
                                    <?= e($batch['product_name']) ?> - <?= e($batch['batch_number']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantite perdue *</label>
                        <input type="number" name="quantity" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motif</label>
                        <input type="text" name="reason" class="form-control" placeholder="Destruction lot expire...">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer</button>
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
                        <?php if (empty($losses)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Aucune perte enregistree.</td></tr>
                        <?php else: ?>
                            <?php foreach ($losses as $l): ?>
                                <tr>
                                    <td class="text-muted"><?= e($l['created_at']) ?></td>
                                    <td><?= e($l['product_name']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= e($l['batch_number']) ?></span></td>
                                    <td class="fw-semibold text-danger"><?= e((string) $l['quantity']) ?></td>
                                    <td class="text-muted"><?= e($l['reason'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
