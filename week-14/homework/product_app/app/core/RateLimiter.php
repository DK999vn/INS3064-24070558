<?php
namespace App\Core;

/**
 * File-based IP rate limiter for login attempts (5 failed attempts / 15 minutes).
 */
class RateLimiter
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_SECONDS = 900; // 15 minutes

    private string $storageDir;

    public function __construct(?string $storageDir = null)
    {
        $this->storageDir = $storageDir ?? (dirname(__DIR__, 2) . '/storage/ratelimit');
        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0755, true);
        }
    }

    private function filePath(string $ip): string
    {
        $safeKey = hash('sha256', $ip);
        return $this->storageDir . '/' . $safeKey . '.json';
    }

    private function load(string $ip): array
    {
        $path = $this->filePath($ip);
        if (!is_file($path)) {
            return ['attempts' => [], 'locked_until' => 0];
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded)) {
            return ['attempts' => [], 'locked_until' => 0];
        }

        $now = time();
        $cutoff = $now - self::WINDOW_SECONDS;
        $attempts = array_values(array_filter(
            $decoded['attempts'] ?? [],
            fn($ts) => is_int($ts) && $ts >= $cutoff
        ));
        $lockedUntil = (int) ($decoded['locked_until'] ?? 0);
        if ($lockedUntil <= $now) {
            $lockedUntil = 0;
        }

        return ['attempts' => $attempts, 'locked_until' => $lockedUntil];
    }

    private function save(string $ip, array $state): void
    {
        file_put_contents($this->filePath($ip), json_encode($state), LOCK_EX);
    }

    /**
     * Returns remaining lockout minutes (> 0) if blocked, or 0 if allowed.
     */
    public function getLockoutMinutes(string $ip): int
    {
        $state = $this->load($ip);
        $now = time();
        if ($state['locked_until'] > $now) {
            return max(1, (int) ceil(($state['locked_until'] - $now) / 60));
        }
        return 0;
    }

    public function recordFailure(string $ip): int
    {
        $state = $this->load($ip);
        $now = time();
        $state['attempts'][] = $now;

        if (count($state['attempts']) >= self::MAX_ATTEMPTS) {
            $state['locked_until'] = $now + self::WINDOW_SECONDS;
        }
        $this->save($ip, $state);
        return $this->getLockoutMinutes($ip);
    }

    public function clear(string $ip): void
    {
        $path = $this->filePath($ip);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
