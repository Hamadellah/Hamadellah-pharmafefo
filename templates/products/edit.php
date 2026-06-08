<!-- Edit product form. -->
<div class="row">
    <div class="col-12 col-lg-7 col-xl-6">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3"><i class="bi bi-pencil-square"></i> Modifier le produit</h2>

                <form method="post" action="/products/update">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= e((string) $product->getId()) ?>">
                    <div class="mb-3">
                        <label class="form-label">Nom du produit *</label>
                        <input type="text" name="name" class="form-control"
                               value="<?= e($product->getName()) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reference *</label>
                        <input type="text" name="reference" class="form-control"
                               value="<?= e($product->getReference()) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categorie</label>
                        <input type="text" name="category" class="form-control"
                               value="<?= e($product->getCategory() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= e($product->getDescription() ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Mettre a jour</button>
                        <a href="/products" class="btn btn-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
