<?php

namespace App\Controller;

use App\Repository\StockBatchRepository;

/**
 * AlertController - expiry alerts, critical filter and supplier returns.
 *
 * The alert COLOR for each batch is computed from its expiry date using the
 * alertLevel() helper, so the list is always up to date.
 */
class AlertController
{
    /**
     * Show all batches with their expiry color badge.
     */
    public function index(): void
    {
        requireLogin();

        $batchRepository = new StockBatchRepository();

        view('alerts/index', [
            'pageTitle'  => 'Alertes de peremption',
            'batches'    => $batchRepository->findAllWithProduct(),
            'onlyCritical' => false,
        ]);
    }

    /**
     * Show only the critical batches (RED or EXPIRED).
     */
    public function critical(): void
    {
        requireLogin();

        $batchRepository = new StockBatchRepository();
        $all = $batchRepository->findAllWithProduct();

        // Keep only the batches whose alert level is RED or EXPIRED.
        $critical = [];
        foreach ($all as $batch) {
            $level = alertLevel($batch['expiry_date'])['level'];
            if ($level === 'RED' || $level === 'EXPIRED') {
                $critical[] = $batch;
            }
        }

        view('alerts/index', [
            'pageTitle'  => 'Produits critiques',
            'batches'    => $critical,
            'onlyCritical' => true,
        ]);
    }

    /**
     * Show the supplier returns page (list + form). Pharmacien action.
     */
    public function returns(): void
    {
        requireRole(['PHARMACIEN']);

        $batchRepository = new StockBatchRepository();

        view('alerts/returns', [
            'pageTitle' => 'Retours fournisseurs',
            'returns'   => $batchRepository->findAllReturns(),
            'batches'   => $batchRepository->findAllWithProduct(),
        ]);
    }

    /**
     * Save a supplier return for a batch. Pharmacien action.
     */
    public function storeReturn(): void
    {
        requireRole(['PHARMACIEN']);
        verifyCsrf();

        $batchId = (int) ($_POST['batch_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        $reason = trim($_POST['reason'] ?? '');

        if ($batchId <= 0 || $quantity <= 0) {
            setFlash('danger', 'Veuillez choisir un lot et une quantite valide.');
            redirect('/alerts/returns');
        }

        $batchRepository = new StockBatchRepository();
        $batch = $batchRepository->findById($batchId);

        if ($batch === null) {
            setFlash('danger', 'Lot introuvable.');
            redirect('/alerts/returns');
        }

        // Record the return.
        $batchRepository->createReturn($batchId, $quantity, $reason);

        // Reduce the batch quantity (never below 0) and update its status.
        $newQuantity = max(0, $batch->getQuantity() - $quantity);
        $batchRepository->updateQuantity($batchId, $newQuantity);
        if ($newQuantity === 0) {
            $batchRepository->updateStatus($batchId, 'RETURNED');
        }

        setFlash('success', 'Retour fournisseur enregistre.');
        redirect('/alerts/returns');
    }
}
