<?php
namespace App\Models;

use PDO;

class ProductModel extends Model
{
    public const PER_PAGE = 10;

    public function paginate(string $search = '', ?int $categoryId = null, int $page = 1, int $perPage = self::PER_PAGE): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = 'p.name LIKE :search';
            $params[':search'] = '%' . $search . '%';
        }
        if ($categoryId !== null && $categoryId > 0) {
            $where[] = 'p.category_id = :category_id';
            $params[':category_id'] = $categoryId;
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM products p {$whereSql}");
        foreach ($params as $key => $val) {
            $type = $key === ':category_id' ? PDO::PARAM_INT : PDO::PARAM_STR;
            $countStmt->bindValue($key, $val, $type);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT p.id, p.name, p.description, p.price, p.category_id, p.image, p.created_at, p.updated_at,
                   c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            {$whereSql}
            ORDER BY p.id DESC
            LIMIT :offset, :perPage
        ";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $type = $key === ':category_id' ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $val, $type);
        }
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => $totalPages,
        ];
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id = :id
            LIMIT 1
        ');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function validate(array $data, array $validCategoryIds): array
    {
        $errors = [];
        $name = trim((string) ($data['name'] ?? ''));
        $priceRaw = trim((string) ($data['price'] ?? ''));
        $categoryRaw = (string) ($data['category_id'] ?? '');

        if ($name === '') {
            $errors['name'] = 'Product name is required.';
        }
        if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw <= 0) {
            $errors['price'] = 'Price must be a positive number.';
        }
        if ($categoryRaw !== '' && !in_array((int) $categoryRaw, $validCategoryIds, true)) {
            $errors['category_id'] = 'Selected category does not exist.';
        }

        return $errors;
    }

    public function create(array $data): int
    {
        $catId = ($data['category_id'] ?? '') === '' ? null : (int) $data['category_id'];
        $stmt = $this->db->prepare('
            INSERT INTO products (name, description, price, category_id, image)
            VALUES (:name, :description, :price, :category_id, :image)
        ');
        $stmt->execute([
            'name' => trim((string) $data['name']),
            'description' => trim((string) ($data['description'] ?? '')),
            'price' => (float) $data['price'],
            'category_id' => $catId,
            'image' => $data['image'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $catId = ($data['category_id'] ?? '') === '' ? null : (int) $data['category_id'];
        $stmt = $this->db->prepare('
            UPDATE products
            SET name = :name, description = :description, price = :price, category_id = :category_id, image = :image
            WHERE id = :id
        ');
        return $stmt->execute([
            'name' => trim((string) $data['name']),
            'description' => trim((string) ($data['description'] ?? '')),
            'price' => (float) $data['price'],
            'category_id' => $catId,
            'image' => $data['image'] ?? null,
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
