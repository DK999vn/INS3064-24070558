<?php
namespace App\Models;

class UserModel extends Model
{
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, email, password, remember_token, created_at FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, email, password, remember_token, created_at FROM users WHERE username = :u OR email = :e LIMIT 1');
        $stmt->execute(['u' => $identifier, 'e' => $identifier]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsUsername(string $username): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
        $stmt->execute(['u' => $username]);
        return (bool) $stmt->fetch();
    }

    public function existsEmail(string $email, int $excludeId = 0): bool
    {
        if ($excludeId > 0) {
            $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :e AND id <> :id LIMIT 1');
            $stmt->execute(['e' => $email, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :e LIMIT 1');
            $stmt->execute(['e' => $email]);
        }
        return (bool) $stmt->fetch();
    }

    public function create(string $username, string $email, string $plainPassword): int
    {
        $stmt = $this->db->prepare('INSERT INTO users (username, email, password) VALUES (:u, :e, :p)');
        $stmt->execute([
            'u' => $username,
            'e' => $email,
            'p' => password_hash($plainPassword, PASSWORD_DEFAULT),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateEmail(int $id, string $email): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET email = :e WHERE id = :id');
        return $stmt->execute(['e' => $email, 'id' => $id]);
    }

    public function updatePassword(int $id, string $newPlainPassword): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password = :p WHERE id = :id');
        return $stmt->execute([
            'p' => password_hash($newPlainPassword, PASSWORD_DEFAULT),
            'id' => $id,
        ]);
    }

    public function setRememberToken(int $id, ?string $hashedToken): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET remember_token = :t WHERE id = :id');
        return $stmt->execute(['t' => $hashedToken, 'id' => $id]);
    }

    public function findByRememberToken(string $hashedToken): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, email, remember_token, created_at FROM users WHERE remember_token = :t LIMIT 1');
        $stmt->execute(['t' => $hashedToken]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
