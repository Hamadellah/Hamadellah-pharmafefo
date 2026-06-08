<?php

namespace App\Controller;

use App\Entity\StockBatch;
use App\Entity\StockMovement;
use App\Repository\ProductRepository;
use App\Repository\StockBatchRepository;
use App\Repository\StockMovementRepository;

/**
 * StockController - batches, stock entries (IN), stock exits (OUT) and history.
 *
 * The OUT operation is where the FEFO rule is applied.
 */
class StockController
{
    /**
     * List all stock batches (with search and status filter).
     */
    public function index(): void
    {
        requireLogin();

        $search = trim($_GET['search'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $batchRepository = new StockBatchRepository();

        view('stock/index', [
            'pageTitle' => 'Stock - Lots',
            'batches'   => $batchRepository->findAllWithProduct($search, $status),
            'search'    => $search,
            'status'    => $status,
        ]);
    }

    /**
     * Show the "new batch" form.
     */
    public function createBatch(): void
    {
        requireRole(['PREPARATEUR']);

        $productRepository = new ProductRepository();
        view('stock/create_batch', [
            'pageTitle' => 'Nouveau lot',
            'products'  => $productRepository->findAll(),
        ]);
    }

    /**
     * Save a new batch. We also record an IN movement for the starting quantity.
     */
    public function storeBatch(): void
    {
        requireRole(['PREPARATEUR']);
        verifyCsrf();

        $productId = (int) ($_POST['product_id'] ?? 0);
        $batchNumber = trim($_POST['batch_number'] ?? '');
        $quantity = (int) ($_POST['quantity'] ?? 0);
        $expiryDate = trim($_POST['expiry_date'] ?? '');

        if ($productId <= 0 || $batchNumber === '' || $expiryDate === '') {
            setFlash('danger', 'Produit, numero de lot et date de peremption sont obligatoires.');
            redirect('/stock/batch/create');
        }

        // The status depends on the expiry date.
        $status = (strtotime($expiryDate) < strtotime('today')) ? 'EXPIRED' : 'ACTIVE';

        $batch = new StockBatch();
        $batch->setProductId($productId);
        $batch->setBatchNumber($batchNumber);
        $batch->setQuantity($quantity);
        $batch->setExpiryDate($expiryDate);
        $batch->setStatus($status);

        $batchRepository = new StockBatchRepository();
        $newBatchId = $batchRepository->create($batch);

        // Record the initial stock as an IN movement (if any quantity).
        if ($quantity > 0) {
            $this->recordMovement($newBatchId, 'IN', $quantity, 'Creation du lot ' . $batchNumber);
        }

        setFlash('success', 'Lot cree avec succes.');
        redirect('/stock');
    }

    /**
     * Show the stock ENTRY (IN) form: add quantity to an existing batch.
     */
    public function entryForm(): void
    {
        requireRole(['PREPARATEUR']);

        $batchRepository = new StockBatchRepository();
        view('stock/entry', [
            'pageTitle' => 'Entree de stock',
            'batches'   => $batchRepository->findAllWithProduct(),
        ]);
    }

    /**
     * Save a stock entry (IN): increase the batch quantity.
     */
    public function storeEntry(): void
    {
        requireRole(['PREPARATEUR']);
        verifyCsrf();

        $batchId = (int) ($_POST['batch_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        $note = trim($_POST['note'] ?? '');

        if ($batchId <= 0 || $quantity <= 0) {
            setFlash('danger', 'Veuillez choisir un lot et une quantite valide.');
            redirect('/stock/entry');
        }

        $batchRepository = new StockBatchRepository();
        $batch = $batchRepository->findById($batchId);

        if ($batch === null) {
            setFlash('danger', 'Lot introuvable.');
            redirect('/stock/entry');
        }

        // Add the quantity and save.
        $batchRepository->updateQuantity($batchId, $batch->getQuantity() + $quantity);
        $this->recordMovement($batchId, 'IN', $quantity, $note);

        setFlash('success', 'Entree de stock enregistree.');
        redirect('/stock/movements');
    }

    /**
     * Show the stock EXIT (OUT) form: choose a product, the FEFO batch is automatic.
     */
    public function exitForm(): void
    {
        requireRole(['PREPARATEUR']);

        $productRepository = new ProductRepository();
        view('stock/exit', [
            'pageTitle' => 'Sortie de stock (FEFO)',
            'products'  => $productRepository->findAll(),
        ]);
    }

    /**
     * Save a stock exit (OUT) using the FEFO rule.
     *
     * We take from the batch with the nearest expiry date first. If one batch
     * is not enough, we continue with the next FEFO batch until the requested
     * quantity is served or there is no more usable stock.
     */
    public function storeExit(): void
    {
        requireRole(['PREPARATEUR']);
        verifyCsrf();

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        $note = trim($_POST['note'] ?? '');

        if ($productId <= 0 || $quantity <= 0) {
            setFlash('danger', 'Veuillez choisir un produit et une quantite valide.');
            redirect('/stock/exit');
        }

        $batchRepository = new StockBatchRepository();

        $remaining = $quantity;       // how much we still need to take out
        $servedFrom = [];             // batch numbers we took from (for the message)

        while ($remaining > 0) {
            // FEFO: get the usable batch with the nearest expiry date.
            $batch = $batchRepository->getFEFOBatch($productId);
            if ($batch === null) {
                break; // no more usable stock
            }

            // Take what we can from this batch.
            $take = min($remaining, $batch->getQuantity());
            $newQuantity = $batch->getQuantity() - $take;

            $batchRepository->updateQuantity($batch->getId(), $newQuantity);
            if ($newQuantity === 0) {
                $batchRepository->updateStatus($batch->getId(), 'EMPTY');
            }

            // Record the OUT movement for this batch.
            $this->recordMovement($batch->getId(), 'OUT', $take, $note);

            $servedFrom[] = $batch->getBatchNumber() . ' (' . $take . ')';
            $remaining -= $take;
        }

        if ($remaining === $quantity) {
            // Nothing could be served at all.
            setFlash('danger', 'Aucun lot utilisable (FEFO) disponible pour ce produit.');
        } elseif ($remaining > 0) {
            // Partially served.
            setFlash('warning', 'Stock insuffisant. Servi depuis: ' . implode(', ', $servedFrom)
                . '. Manquant: ' . $remaining . '.');
        } else {
            setFlash('success', 'Sortie FEFO effectuee depuis: ' . implode(', ', $servedFrom) . '.');
        }

        redirect('/stock/movements');
    }

    /**
     * Show the movement history (recent IN / OUT).
     */
    public function movements(): void
    {
        requireLogin();

        $movementRepository = new StockMovementRepository();
        view('stock/movements', [
            'pageTitle' => 'Mouvements de stock',
            'movements' => $movementRepository->findRecent(100),
        ]);
    }

    /**
     * Small private helper to save a movement linked to the current user.
     * (Private because it is only used inside this controller.)
     */
    private function recordMovement(int $batchId, string $type, int $quantity, string $note): void
    {
        $movement = new StockMovement();
        $movement->setBatchId($batchId);
        $movement->setUserId((int) currentUser()['id']);
        $movement->setType($type);
        $movement->setQuantity($quantity);
        $movement->setNote($note !== '' ? $note : null);

        $movementRepository = new StockMovementRepository();
        $movementRepository->create($movement);
    }
}
