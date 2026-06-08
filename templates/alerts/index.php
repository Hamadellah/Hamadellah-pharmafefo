<!-- Expiry alerts list. The color badge is computed from the expiry date. -->
<div class="page-head">
    <div class="d-flex gap-2">
        <a href="/alerts" class="btn btn-sm <?= empty($onlyCritical) ? 'btn-primary' : 'btn-outline-primary' ?>">
            Toutes les alertes
        </a>
        <a href="/alerts/critical" class="btn btn-sm <?= !empty($onlyCritical) ? 'btn-danger' : 'btn-outline-danger' ?>">
            Produits critiques
        </a>
    </div>
    <!-- Color legend -->
    <div class="d-flex gap-2 align-items-center small">
        <span class="badge bg-success">Bon</span>
        <span class="badge bg-warning text-dark">Bientot (&lt; 90j)</span>
        <span class="badge bg-danger">Critique (&lt; 30j)</span>
        <span class="badge bg-dark">Expire</span>
    </div>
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
                    <th>Jours restants</th>
                    <th>Alerte</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($batches)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Aucune alerte.</td></tr>
                <?php else: ?>
                    <?php foreach ($batches as $batch): ?>
                        <?php $info = alertLevel($batch['expiry_date']); ?>
                        <tr>
                            <td class="fw-semibold"><?= e($batch['product_name']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($batch['batch_number']) ?></span></td>
                            <td><?= e((string) $batch['quantity']) ?></td>
                            <td><?= e($batch['expiry_date']) ?></td>
                            <td>
                                <?php if ($info['days'] < 0): ?>
                                    <span class="text-danger">Expire depuis <?= e((string) abs($info['days'])) ?> j</span>
                                <?php else: ?>
                                    <?= e((string) $info['days']) ?> j
                                <?php endif; ?>
                            </td>
                            <td><span class="badge <?= e($info['badge']) ?>"><?= e($info['label']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
