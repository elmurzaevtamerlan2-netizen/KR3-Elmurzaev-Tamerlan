<?php
declare(strict_types=1);
namespace App\Repositories;

final class OrderRepository {
    public function __construct(private string $storageFile) {}
    public function save(array $order): void {
        $orders = [];
        if (is_file($this->storageFile)) {
            $raw = file_get_contents($this->storageFile);
            if ($raw !== false && trim($raw) !== '') $orders = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        }
        $orders[] = $order;
        $json = json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        if (file_put_contents($this->storageFile, $json, LOCK_EX) === false) throw new \RuntimeException('Не удалось сохранить заказ');
    }
    public function find(string $id): ?array {
        if (!is_file($this->storageFile)) return null;
        $orders = json_decode((string)file_get_contents($this->storageFile), true) ?: [];
        foreach ($orders as $order) if (($order['id'] ?? '') === $id) return $order;
        return null;
    }
}
