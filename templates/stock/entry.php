<!-- Stock ENTRY (IN) form: add quantity to an existing batch. -->
<div class="row">
    <div class="col-12 col-lg-7 col-xl-6">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3"><i class="bi bi-box-arrow-in-down text-primary"></i> Entree de stock</h2>
                <p class="text-muted">Ajoutez de la quantite a un lot existant.</p>

                <form method="post" action="/stock/entry/store">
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
                        <label class="form-label">Quantite a ajouter *</label>
                        <input type="number" name="quantity" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note</label>
                        <input type="text" name="note" class="form-control" placeholder="Reception fournisseur...">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer l'entree</button>
                        <a href="/stock" class="btn btn-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
