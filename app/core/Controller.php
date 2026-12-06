<?php
declare(strict_types=1);

namespace App\Core;

class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = ROOT_PATH . '/app/views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException('View not found: ' . $view);
        }
        require ROOT_PATH . '/app/views/layouts/header.php';
        require $viewFile;
        require ROOT_PATH . '/app/views/layouts/footer.php';
    }
}
