<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 11 - Exercise A (Base Model Class)
 * Date: 2026-12-19
 */

class Model
{
    protected PDO $pdo;
    protected string $table = '';

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Validate SQL column identifiers so dynamic INSERT/UPDATE builders stay safe.
     */
    protected function assertValidIdentifier(string $identifier): void
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $identifier)) {
            throw new InvalidArgumentException("Invalid column identifier: {$identifier}");
        }
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM `{$this->table}` ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM `{$this->table}` WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): string
    {
        $columns = array_keys($data);
        foreach ($columns as $col) {
            $this->assertValidIdentifier($col);
        }

        $colList = implode(', ', array_map(fn($c) => "`{$c}`", $columns));
        $placeholders = implode(', ', array_map(fn($c) => ":{$c}", $columns));
        $sql = "INSERT INTO `{$this->table}` ({$colList}) VALUES ({$placeholders})";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
        return $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $columns = array_keys($data);
        foreach ($columns as $col) {
            $this->assertValidIdentifier($col);
        }

        $assignments = implode(', ', array_map(fn($c) => "`{$c}` = :{$c}", $columns));
        $sql = "UPDATE `{$this->table}` SET {$assignments} WHERE id = :__id";

        $params = $data;
        $params['__id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM `{$this->table}` WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
