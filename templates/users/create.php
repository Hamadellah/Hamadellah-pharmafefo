<!-- New user form (admin). -->
<div class="row">
    <div class="col-12 col-lg-7 col-xl-6">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3"><i class="bi bi-person-plus"></i> Creer un utilisateur</h2>

                <form method="post" action="/users/store">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Nom complet *</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-select" required>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= e($role->value) ?>"><?= e($role->label()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Creer</button>
                        <a href="/users" class="btn btn-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
