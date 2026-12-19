<?php
namespace App\Models;

class CategoryModel extends Model
{
    public function getAll(): array
    {
        $stmt = $this->db->query('
            SELECT c.id, c.name, c.description, c.created_at, COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            GROUP BY c.id, c.name, c.description, c.created_at
            ORDER BY c.name ASC
        ');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('
            SELECT c.id, c.name, c.description, c.created_at, COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            WHERE c.id = :id
            GROUP BY c.id, c.name, c.description, c.created_at
            LIMIT 1
        ');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function validate(array $data): array
    {
        $errors = [];
        if (trim((string) ($data['name'] ?? '')) === '') {
            $errors['name'] = 'Category name is required.';
        }
        return $errors;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
        $stmt->execute([
            'name' => trim((string) $data['name']),
            'description' => trim((string) ($data['description'] ?? '')),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE categories SET name = :name, description = :description WHERE id = :id');
        return $stmt->execute([
            'name' => trim((string) $data['name']),
            'description' => trim((string) ($data['description'] ?? '')),
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
