<!-- New stock batch form. -->
<div class="row">
    <div class="col-12 col-lg-7 col-xl-6">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3"><i class="bi bi-plus-circle"></i> Creer un lot de stock</h2>

                <form method="post" action="/stock/batch/store">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Produit *</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Choisir un produit --</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= e((string) $product->getId()) ?>">
                                    <?= e($product->getName()) ?> (<?= e($product->getReference()) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Numero de lot *</label>
                        <input type="text" name="batch_number" class="form-control" placeholder="LOT-2026-001" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Quantite initiale</label>
                            <input type="number" name="quantity" class="form-control" min="0" value="0">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Date de peremption *</label>
                            <input type="date" name="expiry_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Creer le lot</button>
                        <a href="/stock" class="btn btn-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
