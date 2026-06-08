<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Repository\StockBatchRepository;

/**
 * DashboardController - statistics home page and loss reports (admin).
 */
class DashboardController
{
    /**
     * Show the dashboard with the main statistics cards.
     */
    public function index(): void
    {
        requireLogin();

        $productRepository = new ProductRepository();
        $batchRepository = new StockBatchRepository();

        // Build the numbers shown in the dashboard cards.
        $stats = [
            'totalProducts' => $productRepository->countAll(),
            'totalBatches'  => $batchRepository->countAll(),
            'expiredBatches' => $batchRepository->countExpired(),
            'criticalBatches' => $batchRepository->countCritical(),
            'monthlyLoss'   => $batchRepository->getMonthlyLoss(),
        ];

        // A short list of the batches expiring soonest, for a preview table.
        $batches = $batchRepository->findAllWithProduct();
        $soonBatches = array_slice($batches, 0, 6);

        view('dashboard/index', [
            'pageTitle'   => 'Tableau de bord',
            'stats'       => $stats,
            'soonBatches' => $soonBatches,
        ]);
    }

    /**
     * Show the loss reports page (admin only).
     */
    public function lossReports(): void
    {
        requireRole(['ADMIN']);

        $batchRepository = new StockBatchRepository();

        view('dashboard/loss_reports', [
            'pageTitle'   => 'Rapports de pertes',
            'losses'      => $batchRepository->findAllLossReports(),
            'batches'     => $batchRepository->findAllWithProduct(),
            'monthlyLoss' => $batchRepository->getMonthlyLoss(),
        ]);
    }

    /**
     * Save a new loss report (admin only).
     */
    public function storeLoss(): void
    {
        requireRole(['ADMIN']);
        verifyCsrf();

        $batchId = (int) ($_POST['batch_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        $reason = trim($_POST['reason'] ?? '');

        if ($batchId <= 0 || $quantity <= 0) {
            setFlash('danger', 'Veuillez choisir un lot et une quantite valide.');
            redirect('/reports/loss');
        }

        $batchRepository = new StockBatchRepository();
        $batchRepository->createLossReport($batchId, $quantity, $reason);

        setFlash('success', 'Rapport de perte enregistre.');
        redirect('/reports/loss');
    }
}
