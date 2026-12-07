<?php
declare(strict_types=1);

use App\Core\Database;
use App\Core\SessionManager;

require_once __DIR__ . '/app/Core/SessionManager.php';
SessionManager::start();

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;
    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) require_once $path;
});

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $route = 'dashboard'): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $base = rtrim(dirname($script), '/');
    if ($base === '.') $base = '';
    return ($base === '' ? '' : $base) . '/index.php?r=' . rawurlencode($route);
}

function asset(string $path): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/public/index.php'));
    $base = rtrim(dirname($script), '/');
    return ($base === '' ? '' : $base) . '/assets/' . ltrim($path, '/');
}

function money(mixed $value): string
{
    return '$ ' . number_format((float) $value, 0, ',', '.') . ' COP';
}

/**
 * Ruta pública de la imagen de un producto. Acepta URL externa, "uploads/x.jpg", "img/products/x.jpg"
 * y rutas antiguas como "assets/img/ironman": si el archivo no existe, lo busca por nombre en
 * assets/img/products. Si no hay forma de encontrarlo devuelve null (la vista muestra un marcador).
 */
function image_src(?string $path): ?string
{
    $path = trim((string) $path);
    if ($path === '') return null;
    if (preg_match('#^https?://#i', $path)) return $path;
    if (str_contains($path, '..')) return null;

    $public = __DIR__ . '/public/assets/';
    $rel = preg_replace('#^/?(public/)?assets/#', '', $path);
    if (preg_match('#^[A-Za-z0-9_./-]+$#', $rel) && is_file($public . $rel)) return asset($rel);

    $base = pathinfo($rel, PATHINFO_FILENAME);
    $slug = strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $base));
    foreach ([$base, $slug] as $name) {
        foreach (['jpg', 'jpeg', 'png', 'webp', 'gif'] as $ext) {
            if ($name !== '' && is_file($public . "img/products/$name.$ext")) return asset("img/products/$name.$ext");
        }
    }
    return null;
}
