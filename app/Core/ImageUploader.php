<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/** Valida y guarda la imagen de un producto en public/assets/uploads. */
final class ImageUploader
{
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

    public function __construct(private string $directory, private int $maxBytes = 3145728) {}

    /** Devuelve la ruta relativa a /assets (ej. "uploads/ab12.jpg") o null si no se envió archivo. */
    public function save(?array $file): ?string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('No se pudo subir la imagen (código ' . (int) $file['error'] . '). Máximo 3 MB.');
        }
        if ($file['size'] > $this->maxBytes) {
            throw new RuntimeException('La imagen supera los 3 MB.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            throw new RuntimeException('Formato de imagen no permitido. Usa JPG, PNG, WEBP o GIF.');
        }
        if (!is_dir($this->directory) && !mkdir($this->directory, 0775, true) && !is_dir($this->directory)) {
            throw new RuntimeException('No se pudo crear la carpeta de imágenes.');
        }
        $name = bin2hex(random_bytes(10)) . '.' . self::TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], $this->directory . '/' . $name)) {
            throw new RuntimeException('No se pudo guardar la imagen en el servidor.');
        }
        return 'uploads/' . $name;
    }
}
