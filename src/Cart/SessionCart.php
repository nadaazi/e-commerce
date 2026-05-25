<?php

namespace App\Cart;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class SessionCart implements CartInterface
{
    private const SESSION_KEY = 'cart';

    public function __construct(private readonly RequestStack $requestStack)
    {
    }

    private function getSession(): SessionInterface
    {
        return $this->requestStack->getSession();
    }

    public function add(CartItem $item): void
    {
        $cart = $this->get();
        $productId = $item->getProductId();

        if (isset($cart[$productId])) {
            $existing = $cart[$productId];
            $existing->setQuantity($existing->getQuantity() + $item->getQuantity());
            $cart[$productId] = $existing;
        } else {
            $cart[$productId] = $item;
        }

        $this->getSession()->set(self::SESSION_KEY, $cart);
    }

    public function get(): array
    {
        return $this->getSession()->get(self::SESSION_KEY, []);
    }

    public function remove(int $productId): void
    {
        $cart = $this->get();
        unset($cart[$productId]);
        $this->getSession()->set(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        $this->getSession()->remove(self::SESSION_KEY);
    }

    public function getTotal(): float
    {
        return array_reduce(
            $this->get(),
            fn(float $carry, CartItem $item) => $carry + $item->getTotal(),
            0.0
        );
    }
}
