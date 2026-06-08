<!-- Stock movements history (IN / OUT). -->
<div class="page-head">
    <h2 class="h5 mb-0"><i class="bi bi-arrow-left-right"></i> Historique des mouvements</h2>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Produit</th>
                    <th>Lot</th>
                    <th>Quantite</th>
                    <th>Utilisateur</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($movements)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Aucun mouvement enregistre.</td></tr>
                <?php else: ?>
                    <?php foreach ($movements as $m): ?>
                        <tr>
                            <td class="text-muted"><?= e($m['created_at']) ?></td>
                            <td>
                                <?php if ($m['type'] === 'IN'): ?>
                                    <span class="badge bg-success"><i class="bi bi-arrow-down"></i> Entree</span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><i class="bi bi-arrow-up"></i> Sortie</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($m['product_name']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= e($m['batch_number']) ?></span></td>
                            <td class="fw-semibold"><?= e((string) $m['quantity']) ?></td>
                            <td><?= e($m['user_name']) ?></td>
                            <td class="text-muted"><?= e($m['note'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
