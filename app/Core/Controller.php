<?php
namespace App\Core;

class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $file = dirname(__DIR__) . '/Views/' . $view . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            echo 'No se encontró la vista solicitada.';
            return;
        }
        require $file;
    }

    protected function redirect(string $route): never
    {
        header('Location: ' . url($route));
        exit;
    }

    protected function requirePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }
    }

    /** Mensaje de una sola vez que se muestra en la siguiente pantalla. */
    protected function setFlash(string $type, string $text): void
    {
        $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    }

    protected function popFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
