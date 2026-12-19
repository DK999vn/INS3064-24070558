<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 11 - Exercise A (ProductModel Class)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/model.php';

class ProductModel extends Model
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->table = 'products';
    }

    /**
     * Validate product fields and return an array of error messages.
     */
    public function validate(array $data): array
    {
        $errors = [];
        $name = trim((string) ($data['name'] ?? ''));
        $price = $data['price'] ?? null;
        $stock = $data['stock'] ?? null;

        if ($name === '') {
            $errors[] = 'Product name must not be empty.';
        }

        if (!is_numeric($price) || (float) $price <= 0) {
            $errors[] = 'Product price must be a positive number.';
        }

        if (filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < 0) {
            $errors[] = 'Product stock must be a non-negative integer.';
        }

        return $errors;
    }

    public function create(array $data): string
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            throw new InvalidArgumentException(implode(' ', $errors));
        }
        return parent::create([
            'name' => trim((string) $data['name']),
            'price' => (float) $data['price'],
            'stock' => (int) $data['stock'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            throw new InvalidArgumentException(implode(' ', $errors));
        }
        return parent::update($id, [
            'name' => trim((string) $data['name']),
            'price' => (float) $data['price'],
            'stock' => (int) $data['stock'],
        ]);
    }
}
