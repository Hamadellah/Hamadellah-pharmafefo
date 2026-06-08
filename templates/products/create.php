<!-- New product form. -->
<div class="row">
    <div class="col-12 col-lg-7 col-xl-6">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3"><i class="bi bi-plus-circle"></i> Ajouter un produit</h2>

                <form method="post" action="/products/store">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Nom du produit *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reference *</label>
                        <input type="text" name="reference" class="form-control" placeholder="MED-006" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categorie</label>
                        <input type="text" name="category" class="form-control" placeholder="Antibiotique...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer</button>
                        <a href="/products" class="btn btn-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
