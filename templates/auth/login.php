<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - PharmaFEFO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-logo"><i class="bi bi-capsule-pill"></i></div>
        <h1>PharmaFEFO</h1>
        <p class="subtitle">Gestion de stock pharmacie - FEFO</p>

        <!-- Flash messages (e.g. wrong password) -->
        <?php foreach (getFlash() as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>

        <form method="post" action="/login">
            <?= csrfField() ?>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="email@pharmafefo.com" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="********" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Se connecter
            </button>
        </form>

        <div class="demo-box">
            <strong>Comptes de demonstration</strong> (mot de passe: <code>password123</code>)<br>
            Admin: <code>admin@pharmafefo.com</code><br>
            Pharmacien: <code>pharmacien@pharmafefo.com</code><br>
            Preparateur: <code>preparateur@pharmafefo.com</code>
        </div>
    </div>
</div>
</body>
</html>
