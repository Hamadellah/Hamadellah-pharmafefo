<?php

namespace App\Repository;

use App\Entity\StockMovement;
use PDO;
use Database;

/**
 * StockMovementRepository.
 * All SQL for the "stock_movements" table lives here.
 */
class StockMovementRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Insert a new movement (IN or OUT).
     */
    public function create(StockMovement $movement): void
    {
        $sql = 'INSERT INTO stock_movements (batch_id, user_id, type, quantity, note)
                VALUES (:batch_id, :user_id, :type, :quantity, :note)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'batch_id' => $movement->getBatchId(),
            'user_id'  => $movement->getUserId(),
            'type'     => $movement->getType(),
            'quantity' => $movement->getQuantity(),
            'note'     => $movement->getNote(),
        ]);
    }

    /**
     * List the most recent movements with batch, product and user names.
     * Returns plain arrays because several tables are joined for display.
     */
    public function findRecent(int $limit = 50): array
    {
        // LIMIT cannot be a bound parameter in all drivers, so we cast to int
        // ourselves to keep it safe (no user text is used here).
        $limit = (int) $limit;

        $sql = "SELECT m.*, b.batch_number, p.name AS product_name, u.full_name AS user_name
                FROM stock_movements m
                JOIN stock_batches b ON b.id = m.batch_id
                JOIN products p ON p.id = b.product_id
                JOIN users u ON u.id = m.user_id
                ORDER BY m.created_at DESC, m.id DESC
                LIMIT {$limit}";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * List all movements of one batch.
     */
    public function findByBatch(int $batchId): array
    {
        $sql = 'SELECT m.*, u.full_name AS user_name
                FROM stock_movements m
                JOIN users u ON u.id = m.user_id
                WHERE m.batch_id = :batch_id
                ORDER BY m.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['batch_id' => $batchId]);
        return $stmt->fetchAll();
    }
}
