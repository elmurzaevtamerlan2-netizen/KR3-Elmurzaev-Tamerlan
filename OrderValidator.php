<?php
declare(strict_types=1);
namespace App\Validators;

final class OrderValidator {
    public function validate(array $input, array $deliveryMethods): array {
        $data = [
            'name' => trim((string)($input['name'] ?? '')),
            'email' => trim((string)($input['email'] ?? '')),
            'phone' => trim((string)($input['phone'] ?? '')),
            'address' => trim((string)($input['address'] ?? '')),
            'delivery_id' => trim((string)($input['delivery_id'] ?? '')),
        ];
        $errors = [];
        if ($data['name'] === '') $errors['name'] = 'Укажите имя';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Укажите корректный email';
        if ($data['phone'] === '' || !preg_match('/^[0-9+()\\-\\s]{7,20}$/', $data['phone'])) $errors['phone'] = 'Укажите корректный телефон';
        if ($data['address'] === '') $errors['address'] = 'Укажите адрес или пункт выдачи';
        $ids = array_column($deliveryMethods, 'id');
        if (!in_array($data['delivery_id'], $ids, true)) $errors['delivery_id'] = 'Выберите доступный способ доставки';
        return [$data, $errors];
    }
}
