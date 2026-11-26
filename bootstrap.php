<?php
declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;
    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render(string $view, array $data = []): void {
    $viewFile = __DIR__ . '/views/' . $view . '.php';
    if (!is_file($viewFile)) throw new RuntimeException('Представление не найдено');
    extract($data, EXTR_SKIP);
    ob_start();
    require $viewFile;
    $content = (string)ob_get_clean();
    require __DIR__ . '/views/layout.php';
}
