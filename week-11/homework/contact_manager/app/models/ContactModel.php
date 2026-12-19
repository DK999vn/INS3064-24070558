<?php
namespace App\Models;

/**
 * Contact data-access model using PDO prepared statements exclusively.
 */
class ContactModel extends Model
{
    private const ALLOWED_GROUPS = ['Family', 'Friends', 'Work', 'General', 'Other'];
    private const ALLOWED_SORT_COLUMNS = [
        'name' => 'name',
        'email' => 'email',
        'phone' => 'phone',
        'group_name' => 'group_name',
        'created_at' => 'created_at',
    ];

    public static function groups(): array
    {
        return self::ALLOWED_GROUPS;
    }

    public function getAll(string $search = '', string $sortKey = 'name', string $direction = 'ASC'): array
    {
        $column = self::ALLOWED_SORT_COLUMNS[$sortKey] ?? 'name';
        $dir = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';

        $sql = 'SELECT id, name, email, phone, group_name, notes, created_at FROM contacts';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE name LIKE :search_name OR email LIKE :search_email';
            $params['search_name'] = '%' . $search . '%';
            $params['search_email'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY {$column} {$dir}, id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM contacts WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function emailExists(string $email, int $excludeId = 0): bool
    {
        if ($excludeId > 0) {
            $stmt = $this->db->prepare('SELECT id FROM contacts WHERE email = :email AND id <> :id LIMIT 1');
            $stmt->execute(['email' => $email, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM contacts WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
        }
        return (bool) $stmt->fetch();
    }

    public function validate(array $data, int $excludeId = 0): array
    {
        $errors = [];
        $name = trim((string) ($data['name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $group = (string) ($data['group_name'] ?? 'General');

        if ($name === '') {
            $errors[] = 'Name is required.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        } elseif ($this->emailExists($email, $excludeId)) {
            $errors[] = 'This email address is already registered to another contact.';
        }
        if (!in_array($group, self::ALLOWED_GROUPS, true)) {
            $errors[] = 'Please choose a valid group.';
        }

        return $errors;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('
            INSERT INTO contacts (name, email, phone, group_name, notes)
            VALUES (:name, :email, :phone, :group_name, :notes)
        ');
        $stmt->execute([
            'name' => trim((string) $data['name']),
            'email' => trim((string) $data['email']),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'group_name' => (string) ($data['group_name'] ?? 'General'),
            'notes' => trim((string) ($data['notes'] ?? '')),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('
            UPDATE contacts
            SET name = :name, email = :email, phone = :phone, group_name = :group_name, notes = :notes
            WHERE id = :id
        ');
        return $stmt->execute([
            'name' => trim((string) $data['name']),
            'email' => trim((string) $data['email']),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'group_name' => (string) ($data['group_name'] ?? 'General'),
            'notes' => trim((string) ($data['notes'] ?? '')),
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
