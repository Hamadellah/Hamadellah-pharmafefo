<!-- Dashboard: statistics cards + a preview of batches expiring soon. -->

<div class="row g-3 mb-2">
    <!-- Total products -->
    <div class="col-12 col-sm-6 col-xl">
        <div class="stat-card">
            <div class="stat-icon bg-icon-blue"><i class="bi bi-box-seam"></i></div>
            <div>
                <div class="stat-value"><?= e((string) $stats['totalProducts']) ?></div>
                <div class="stat-label">Produits</div>
            </div>
        </div>
    </div>

    <!-- Total batches -->
    <div class="col-12 col-sm-6 col-xl">
        <div class="stat-card">
            <div class="stat-icon bg-icon-green"><i class="bi bi-boxes"></i></div>
            <div>
                <div class="stat-value"><?= e((string) $stats['totalBatches']) ?></div>
                <div class="stat-label">Lots en stock</div>
            </div>
        </div>
    </div>

    <!-- Critical batches -->
    <div class="col-12 col-sm-6 col-xl">
        <div class="stat-card">
            <div class="stat-icon bg-icon-orange"><i class="bi bi-exclamation-triangle"></i></div>
            <div>
                <div class="stat-value"><?= e((string) $stats['criticalBatches']) ?></div>
                <div class="stat-label">Lots critiques (&lt; 30j)</div>
            </div>
        </div>
    </div>

    <!-- Expired batches -->
    <div class="col-12 col-sm-6 col-xl">
        <div class="stat-card">
            <div class="stat-icon bg-icon-red"><i class="bi bi-calendar-x"></i></div>
            <div>
                <div class="stat-value"><?= e((string) $stats['expiredBatches']) ?></div>
                <div class="stat-label">Lots expires</div>
            </div>
        </div>
    </div>

    <!-- Monthly losses -->
    <div class="col-12 col-sm-6 col-xl">
        <div class="stat-card">
            <div class="stat-icon bg-icon-purple"><i class="bi bi-graph-down"></i></div>
            <div>
                <div class="stat-value"><?= e((string) $stats['monthlyLoss']) ?></div>
                <div class="stat-label">Pertes du mois</div>
            </div>
        </div>
    </div>
</div>

<!-- Batches expiring soon -->
<div class="page-head mt-4">
    <h2 class="h5 mb-0"><i class="bi bi-hourglass-split"></i> Lots a surveiller</h2>
    <a href="/alerts/critical" class="btn btn-sm btn-outline-danger">Voir les produits critiques</a>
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
                </tr>
            </thead>
            <tbody>
                <?php if (empty($soonBatches)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucun lot enregistre.</td></tr>
                <?php else: ?>
                    <?php foreach ($soonBatches as $batch): ?>
                        <tr>
                            <td><?= e($batch['product_name']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($batch['batch_number']) ?></span></td>
                            <td><?= e((string) $batch['quantity']) ?></td>
                            <td><?= e($batch['expiry_date']) ?></td>
                            <td><?= alertBadge($batch['expiry_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
