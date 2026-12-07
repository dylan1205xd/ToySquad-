<?php
declare(strict_types=1);

// COPIA este archivo como config/database.php y ajusta tus datos.
// Conexión a la base de datos `toysquad` (MySQL/MariaDB de XAMPP).
// Si tu root tiene contraseña, escríbela en 'password'.
return [
    'host'     => 'localhost',
    'port'     => 3306,
    'database' => 'toysquad',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',

    // true  = muestra el error técnico real en pantalla (úsalo mientras desarrollas)
    // false = mensaje genérico (úsalo al publicar)
    'debug'    => true,
];
