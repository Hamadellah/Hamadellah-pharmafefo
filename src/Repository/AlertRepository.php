<?php

namespace App\Repository;

use App\Entity\Alert;
use PDO;
use Database;

/**
 * AlertRepository.
 * All SQL for the "alerts" table lives here.
 *
 * Most alert colors are computed on the fly from the batch expiry date
 * (see the alert_level() helper). This table is used to STORE alerts that
 * the pharmacien wants to keep / acknowledge.
 */
class AlertRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Insert a new alert row.
     */
    public function create(Alert $alert): void
    {
        $sql = 'INSERT INTO alerts (batch_id, level, message)
                VALUES (:batch_id, :level, :message)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'batch_id' => $alert->getBatchId(),
            'level'    => $alert->getLevel(),
            'message'  => $alert->getMessage(),
        ]);
    }

    /**
     * List all saved alerts with batch and product info (for display).
     */
    public function findAllWithProduct(): array
    {
        $sql = 'SELECT a.*, b.batch_number, b.expiry_date, p.name AS product_name
                FROM alerts a
                JOIN stock_batches b ON b.id = a.batch_id
                JOIN products p ON p.id = b.product_id
                ORDER BY a.created_at DESC';
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Delete an alert by id.
     */
    public function delete(int $id): void
    {
        $sql = 'DELETE FROM alerts WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    /**
     * Count saved alerts (for the dashboard).
     */
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM alerts')->fetchColumn();
    }
}
