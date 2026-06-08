<?php

namespace App\Repository;

use App\Entity\Product;
use PDO;
use Database;

/**
 * ProductRepository.
 * All SQL for the "products" table lives here.
 */
class ProductRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Turn one database row into a Product object.
     */
    private function hydrate(array $row): Product
    {
        $product = new Product();
        $product->setId((int) $row['id']);
        $product->setName($row['name']);
        $product->setReference($row['reference']);
        $product->setCategory($row['category']);
        $product->setDescription($row['description']);
        $product->setCreatedAt($row['created_at']);
        return $product;
    }

    /**
     * Return all products, with an optional text search on name or reference.
     * @return Product[]
     */
    public function findAll(string $search = ''): array
    {
        if ($search !== '') {
            $sql = 'SELECT * FROM products
                    WHERE name LIKE :s OR reference LIKE :s
                    ORDER BY name ASC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['s' => '%' . $search . '%']);
        } else {
            $sql = 'SELECT * FROM products ORDER BY name ASC';
            $stmt = $this->db->query($sql);
        }

        $products = [];
        foreach ($stmt->fetchAll() as $row) {
            $products[] = $this->hydrate($row);
        }
        return $products;
    }

    /**
     * Find one product by id.
     */
    public function findById(int $id): ?Product
    {
        $sql = 'SELECT * FROM products WHERE id = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    /**
     * Insert a new product.
     */
    public function create(Product $product): void
    {
        $sql = 'INSERT INTO products (name, reference, category, description)
                VALUES (:name, :reference, :category, :description)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name'        => $product->getName(),
            'reference'   => $product->getReference(),
            'category'    => $product->getCategory(),
            'description' => $product->getDescription(),
        ]);
    }

    /**
     * Update an existing product.
     */
    public function update(Product $product): void
    {
        $sql = 'UPDATE products
                SET name = :name, reference = :reference,
                    category = :category, description = :description
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name'        => $product->getName(),
            'reference'   => $product->getReference(),
            'category'    => $product->getCategory(),
            'description' => $product->getDescription(),
            'id'          => $product->getId(),
        ]);
    }

    /**
     * Delete a product by id (its batches are removed by the database cascade).
     */
    public function delete(int $id): void
    {
        $sql = 'DELETE FROM products WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    /**
     * Count all products (for the dashboard).
     */
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM products')->fetchColumn();
    }
}
