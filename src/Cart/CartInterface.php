<?php

namespace App\Cart;

interface CartInterface
{
    public function add(CartItem $item): void;

    public function get(): array;

    public function remove(int $productId): void;

    public function clear(): void;

    public function getTotal(): float;
}
