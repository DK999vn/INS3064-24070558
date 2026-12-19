<?php
namespace App\Core;

class ImageUploader
{
    private const MAX_BYTES = 2 * 1024 * 1024; // 2 MB
    private const ALLOWED_MAP = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/gif' => ['gif'],
    ];

    private string $uploadDir;

    public function __construct(?string $uploadDir = null)
    {
        $this->uploadDir = $uploadDir ?? (dirname(__DIR__, 2) . '/public/uploads');
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Multi-method upload validation: extension allowlist, finfo MIME type,
     * max 2 MB size limit, getimagesize() verification, and randomized filename.
     */
    public function upload(array $file, ?string &$error = null): ?string
    {
        $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($code === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($code !== UPLOAD_ERR_OK) {
            $error = 'File upload failed (error code ' . (int) $code . ').';
            return null;
        }
        if (($file['size'] ?? 0) > self::MAX_BYTES) {
            $error = 'Image must not exceed 2 MB.';
            return null;
        }

        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!isset(self::ALLOWED_MAP[$mime]) || !in_array($ext, self::ALLOWED_MAP[$mime], true)) {
            $error = 'Only valid JPEG, PNG, and GIF images are allowed.';
            return null;
        }

        // Verify the uploaded file is genuinely a valid image header
        if (@getimagesize($file['tmp_name']) === false) {
            $error = 'Uploaded file failed image integrity verification.';
            return null;
        }

        $safeName = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_MAP[$mime][0];
        $destination = $this->uploadDir . '/' . $safeName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $error = 'Failed to store uploaded image.';
            return null;
        }

        return $safeName;
    }

    public function delete(?string $filename): void
    {
        if (!$filename) {
            return;
        }
        $path = $this->uploadDir . '/' . basename($filename);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
