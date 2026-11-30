<?php
declare(strict_types=1);

function render(string $view, array $data = []): void {
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/Views/' . $view . '.php';
    $layout = __DIR__ . '/Views/layouts/app.php';
    ob_start();
    require $viewFile;
    $content = ob_get_clean();
    require $layout;
}
