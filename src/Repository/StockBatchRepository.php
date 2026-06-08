<?php

namespace App\Repository;

use App\Entity\StockBatch;
use PDO;
use Database;

/**
 * StockBatchRepository.
 *
 * All SQL for the "stock_batches" table lives here. It also contains the
 * most important method of the whole app: getFEFOBatch().
 *
 * NOTE: to keep the repository list short (as in the project structure),
 * the small SQL for supplier returns and loss reports is also placed here,
 * because both are always linked to a stock batch.
 */
class StockBatchRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Turn one database row into a StockBatch object.
     */
    private function hydrate(array $row): StockBatch
    {
        $batch = new StockBatch();
        $batch->setId((int) $row['id']);
        $batch->setProductId((int) $row['product_id']);
        $batch->setBatchNumber($row['batch_number']);
        $batch->setQuantity((int) $row['quantity']);
        $batch->setExpiryDate($row['expiry_date']);
        $batch->setStatus($row['status']);
        $batch->setCreatedAt($row['created_at']);
        return $batch;
    }

    // =================================================================
    //  THE FEFO METHOD
    // =================================================================

    /**
     * Get the FEFO batch for a product: First Expired, First Out.
     *
     * Rules:
     *   - quantity must be greater than 0
     *   - the batch must NOT be expired (expiry_date >= today)
     *   - we take the one with the nearest expiry date (ORDER BY ... ASC LIMIT 1)
     *
     * Returns null if no usable batch exists.
     */
    public function getFEFOBatch(int $productId): ?StockBatch
    {
        $sql = 'SELECT * FROM stock_batches
                WHERE product_id = :product_id
                  AND quantity > 0
                  AND expiry_date >= CURDATE()
                  AND status = :status
                ORDER BY expiry_date ASC
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'product_id' => $productId,
            'status'     => 'ACTIVE',
        ]);

        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    // =================================================================
    //  BASIC READ / WRITE
    // =================================================================

    /**
     * Return all batches WITH their product name (for the list page).
     * Supports an optional search and an optional status filter.
     * Returns plain arrays because we join two tables for display.
     */
    public function findAllWithProduct(string $search = '', string $statusFilter = ''): array
    {
        $sql = 'SELECT b.*, p.name AS product_name, p.reference AS product_reference
                FROM stock_batches b
                JOIN products p ON p.id = b.product_id
                WHERE 1 = 1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (p.name LIKE :s OR b.batch_number LIKE :s)';
            $params['s'] = '%' . $search . '%';
        }
        if ($statusFilter !== '') {
            $sql .= ' AND b.status = :status';
            $params['status'] = $statusFilter;
        }

        $sql .= ' ORDER BY b.expiry_date ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Find one batch by id (as an entity).
     */
    public function findById(int $id): ?StockBatch
    {
        $sql = 'SELECT * FROM stock_batches WHERE id = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    /**
     * Return all batches of one product (as entities).
     * @return StockBatch[]
     */
    public function findByProduct(int $productId): array
    {
        $sql = 'SELECT * FROM stock_batches
                WHERE product_id = :pid
                ORDER BY expiry_date ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $productId]);

        $batches = [];
        foreach ($stmt->fetchAll() as $row) {
            $batches[] = $this->hydrate($row);
        }
        return $batches;
    }

    /**
     * Insert a new batch and return its new id.
     */
    public function create(StockBatch $batch): int
    {
        $sql = 'INSERT INTO stock_batches (product_id, batch_number, quantity, expiry_date, status)
                VALUES (:product_id, :batch_number, :quantity, :expiry_date, :status)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'product_id'   => $batch->getProductId(),
            'batch_number' => $batch->getBatchNumber(),
            'quantity'     => $batch->getQuantity(),
            'expiry_date'  => $batch->getExpiryDate(),
            'status'       => $batch->getStatus(),
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Change the quantity of a batch (used by IN and OUT movements).
     */
    public function updateQuantity(int $id, int $newQuantity): void
    {
        $sql = 'UPDATE stock_batches SET quantity = :q WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['q' => $newQuantity, 'id' => $id]);
    }

    /**
     * Change the status of a batch (ACTIVE / EXPIRED / RETURNED / EMPTY).
     */
    public function updateStatus(int $id, string $status): void
    {
        $sql = 'UPDATE stock_batches SET status = :status WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['status' => $status, 'id' => $id]);
    }

    /**
     * Delete a batch by id.
     */
    public function delete(int $id): void
    {
        $sql = 'DELETE FROM stock_batches WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    // =================================================================
    //  DASHBOARD COUNTERS
    // =================================================================

    /** Count all batches. */
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM stock_batches')->fetchColumn();
    }

    /** Count expired batches (expiry date already passed). */
    public function countExpired(): int
    {
        $sql = 'SELECT COUNT(*) FROM stock_batches WHERE expiry_date < CURDATE()';
        return (int) $this->db->query($sql)->fetchColumn();
    }

    /**
     * Count "critical" batches: still usable but expiring within 30 days.
     */
    public function countCritical(): int
    {
        $sql = 'SELECT COUNT(*) FROM stock_batches
                WHERE quantity > 0
                  AND expiry_date >= CURDATE()
                  AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)';
        return (int) $this->db->query($sql)->fetchColumn();
    }

    // =================================================================
    //  SUPPLIER RETURNS  (managed by the pharmacien)
    // =================================================================

    /** Record a supplier return for a batch. */
    public function createReturn(int $batchId, int $quantity, string $reason): void
    {
        $sql = 'INSERT INTO returns (batch_id, quantity, reason)
                VALUES (:batch_id, :quantity, :reason)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'batch_id' => $batchId,
            'quantity' => $quantity,
            'reason'   => $reason,
        ]);
    }

    /** List all supplier returns with batch and product info. */
    public function findAllReturns(): array
    {
        $sql = 'SELECT r.*, b.batch_number, p.name AS product_name
                FROM returns r
                JOIN stock_batches b ON b.id = r.batch_id
                JOIN products p ON p.id = b.product_id
                ORDER BY r.created_at DESC';
        return $this->db->query($sql)->fetchAll();
    }

    // =================================================================
    //  LOSS REPORTS  (used by the admin / dashboard)
    // =================================================================

    /** Record a loss (destroyed / lost stock) for a batch. */
    public function createLossReport(int $batchId, int $quantity, string $reason): void
    {
        $sql = 'INSERT INTO loss_reports (batch_id, quantity, reason)
                VALUES (:batch_id, :quantity, :reason)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'batch_id' => $batchId,
            'quantity' => $quantity,
            'reason'   => $reason,
        ]);
    }

    /** List all loss reports with batch and product info. */
    public function findAllLossReports(): array
    {
        $sql = 'SELECT l.*, b.batch_number, p.name AS product_name
                FROM loss_reports l
                JOIN stock_batches b ON b.id = l.batch_id
                JOIN products p ON p.id = b.product_id
                ORDER BY l.created_at DESC';
        return $this->db->query($sql)->fetchAll();
    }

    /** Total quantity lost during the current month (for the dashboard). */
    public function getMonthlyLoss(): int
    {
        $sql = "SELECT COALESCE(SUM(quantity), 0) FROM loss_reports
                WHERE MONTH(created_at) = MONTH(CURDATE())
                  AND YEAR(created_at) = YEAR(CURDATE())";
        return (int) $this->db->query($sql)->fetchColumn();
    }
}
