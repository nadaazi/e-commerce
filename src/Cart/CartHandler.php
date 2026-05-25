<?php

namespace App\Cart;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private readonly CartInterface $cart,
    ) {
    }

    public function addToCart(CartItem $item): void
    {
        $this->cart->add($item);
    }

    public function getCartItems(): array
    {
        return $this->cart->get();
    }

    public function removeFromCart(int $productId): void
    {
        $this->cart->remove($productId);
    }

    public function clearCart(): void
    {
        $this->cart->clear();
    }

    public function getTotal(): float
    {
        return $this->cart->getTotal();
    }
}
