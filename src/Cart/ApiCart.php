<?php

namespace App\Cart;

/**
 * Stratégie simulant la gestion du panier via une API externe.
 * Utilise dd() pour simuler les appels API (à des fins de test).
 */
class ApiCart implements CartInterface
{
    public function add(CartItem $item): void
    {
        dd('ApiCart::add() - Appel API pour ajouter au panier', $item);
    }

    public function get(): array
    {
        dd('ApiCart::get() - Appel API pour récupérer le panier');
    }

    public function remove(int $productId): void
    {
        dd('ApiCart::remove() - Appel API pour supprimer le produit', $productId);
    }

    public function clear(): void
    {
        dd('ApiCart::clear() - Appel API pour vider le panier');
    }

    public function getTotal(): float
    {
        dd('ApiCart::getTotal() - Appel API pour calculer le total');
    }
}
