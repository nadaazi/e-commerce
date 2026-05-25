<?php

namespace App\Cart;

class CartItem
{
    public function __construct(
        private int $productId,
        private string $productName,
        private float $price,
        private int $quantity = 1,
    ) {
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getProductName(): string
    {
        return $this->productName;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getTotal(): float
    {
        return $this->price * $this->quantity;
    }
}
