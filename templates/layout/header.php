<?php
// Header layout: <head>, top navbar and left sidebar.
// $pageTitle is provided by the controller (with a default below).
$pageTitle = $pageTitle ?? 'PharmaFEFO';
$user = currentUser();
$role = $user['role'] ?? '';
// Current path, used to highlight the active menu link.
$current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

/** Small helper: returns "active" if the link matches the current page. */
function navActive(string $path, string $current): string
{
    return $path === $current ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - PharmaFEFO</title>

    <!-- Bootstrap 5 + icons (loaded from a CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Our own styles -->
    <link href="/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-layout">

    <!-- ===================== SIDEBAR ===================== -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-capsule-pill"></i>
            <span>PharmaFEFO</span>
        </div>

        <nav class="sidebar-nav">
            <a class="nav-link <?= navActive('/dashboard', $current) ?>" href="/dashboard">
                <i class="bi bi-speedometer2"></i> <span>Tableau de bord</span>
            </a>
            <a class="nav-link <?= navActive('/products', $current) ?>" href="/products">
                <i class="bi bi-box-seam"></i> <span>Produits</span>
            </a>
            <a class="nav-link <?= navActive('/stock', $current) ?>" href="/stock">
                <i class="bi bi-boxes"></i> <span>Stock / Lots</span>
            </a>
            <a class="nav-link <?= navActive('/stock/movements', $current) ?>" href="/stock/movements">
                <i class="bi bi-arrow-left-right"></i> <span>Mouvements</span>
            </a>
            <a class="nav-link <?= navActive('/alerts', $current) ?>" href="/alerts">
                <i class="bi bi-bell"></i> <span>Alertes</span>
            </a>

            <?php if ($role === 'PHARMACIEN' || $role === 'ADMIN'): ?>
                <a class="nav-link <?= navActive('/alerts/returns', $current) ?>" href="/alerts/returns">
                    <i class="bi bi-arrow-return-left"></i> <span>Retours</span>
                </a>
            <?php endif; ?>

            <?php if ($role === 'ADMIN'): ?>
                <a class="nav-link <?= navActive('/reports/loss', $current) ?>" href="/reports/loss">
                    <i class="bi bi-graph-down"></i> <span>Rapports de pertes</span>
                </a>
                <a class="nav-link <?= navActive('/users', $current) ?>" href="/users">
                    <i class="bi bi-people"></i> <span>Utilisateurs</span>
                </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <small>FEFO &middot; First Expired First Out</small>
        </div>
    </aside>

    <!-- ===================== MAIN AREA ===================== -->
    <div class="main-area">

        <!-- Top navbar -->
        <header class="topbar">
            <h1 class="topbar-title"><?= e($pageTitle) ?></h1>
            <div class="topbar-user">
                <span class="badge bg-light text-dark border me-2">
                    <i class="bi bi-person-circle"></i>
                    <?= e($user['full_name'] ?? '') ?>
                </span>
                <span class="badge bg-primary me-2"><?= e($role) ?></span>
                <a href="/logout" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Deconnexion
                </a>
            </div>
        </header>

        <!-- Page content -->
        <main class="content">

            <!-- Flash messages -->
            <?php foreach (getFlash() as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endforeach; ?>
