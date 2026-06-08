<?php

namespace App\Repository;

use App\Entity\User;
use PDO;
use Database;

/**
 * UserRepository.
 *
 * A repository is the ONLY place where we write SQL for a table.
 * Here we read and write the "users" table using PDO prepared statements.
 */
class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        // Get the shared database connection.
        $this->db = Database::getConnection();
    }

    /**
     * Turn one database row (array) into a User object.
     */
    private function hydrate(array $row): User
    {
        $user = new User();
        $user->setId((int) $row['id']);
        $user->setFullName($row['full_name']);
        $user->setEmail($row['email']);
        $user->setPassword($row['password']);
        $user->setRole($row['role']);
        $user->setCreatedAt($row['created_at']);
        return $user;
    }

    /**
     * Find one user by email (used for login). Returns null if not found.
     */
    public function findByEmail(string $email): ?User
    {
        $sql = 'SELECT * FROM users WHERE email = :email LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);

        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    /**
     * Find one user by id. Returns null if not found.
     */
    public function findById(int $id): ?User
    {
        $sql = 'SELECT * FROM users WHERE id = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    /**
     * Return all users (most recent first).
     * @return User[]
     */
    public function findAll(): array
    {
        $sql = 'SELECT * FROM users ORDER BY id ASC';
        $stmt = $this->db->query($sql);

        $users = [];
        foreach ($stmt->fetchAll() as $row) {
            $users[] = $this->hydrate($row);
        }
        return $users;
    }

    /**
     * Insert a new user. The password must already be hashed.
     */
    public function create(User $user): void
    {
        $sql = 'INSERT INTO users (full_name, email, password, role)
                VALUES (:full_name, :email, :password, :role)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'full_name' => $user->getFullName(),
            'email'     => $user->getEmail(),
            'password'  => $user->getPassword(),
            'role'      => $user->getRole(),
        ]);
    }

    /**
     * Update an existing user (without touching the password here).
     */
    public function update(User $user): void
    {
        $sql = 'UPDATE users
                SET full_name = :full_name, email = :email, role = :role
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'full_name' => $user->getFullName(),
            'email'     => $user->getEmail(),
            'role'      => $user->getRole(),
            'id'        => $user->getId(),
        ]);
    }

    /**
     * Change only the password of a user (already hashed).
     */
    public function updatePassword(int $id, string $hashedPassword): void
    {
        $sql = 'UPDATE users SET password = :password WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['password' => $hashedPassword, 'id' => $id]);
    }

    /**
     * Delete a user by id.
     */
    public function delete(int $id): void
    {
        $sql = 'DELETE FROM users WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    /**
     * Count all users (for the dashboard).
     */
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
