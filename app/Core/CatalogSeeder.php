<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use RuntimeException;

/** Ejecuta database/03_catalogo_figuras.sql desde la aplicación (equivale a importarlo en phpMyAdmin). */
final class CatalogSeeder
{
    public function __construct(private PDO $db, private string $file) {}

    public function run(): int
    {
        $sql = @file_get_contents($this->file);
        if ($sql === false) throw new RuntimeException('No se encontró database/03_catalogo_figuras.sql.');
        $sql = preg_replace('/^\s*--.*$/m', '', $sql);
        $n = 0;
        foreach (array_filter(array_map('trim', explode(";\n", $sql))) as $statement) {
            if (preg_match('/^(USE|SET)\b/i', $statement)) continue;
            $this->db->exec($statement);
            $n++;
        }
        return $n;
    }
}
