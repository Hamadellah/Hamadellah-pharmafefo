<!-- Stock EXIT (OUT) form: choose a product, the FEFO batch is chosen automatically. -->
<div class="row">
    <div class="col-12 col-lg-7 col-xl-6">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3"><i class="bi bi-box-arrow-up text-danger"></i> Sortie de stock (FEFO)</h2>
                <div class="alert alert-info py-2">
                    <i class="bi bi-info-circle"></i>
                    Le systeme choisit automatiquement le lot dont la date de peremption est la plus proche
                    (<strong>First Expired, First Out</strong>).
                </div>

                <form method="post" action="/stock/exit/store">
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
                        <label class="form-label">Quantite a sortir *</label>
                        <input type="number" name="quantity" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note</label>
                        <input type="text" name="note" class="form-control" placeholder="Vente, ordonnance...">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger"><i class="bi bi-box-arrow-up"></i> Sortir (FEFO)</button>
                        <a href="/stock" class="btn btn-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
