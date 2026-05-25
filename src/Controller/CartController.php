<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Cart\CartItem;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cart', name: 'app_cart_')]
class CartController extends AbstractController
{
    public function __construct(private readonly CartHandler $cartHandler)
    {
    }

    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $this->cartHandler->getCartItems(),
            'total' => $this->cartHandler->getTotal(),
        ]);
    }

    #[Route('/add/{id}', name: 'add', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function add(int $id, Request $request, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        $quantity = max(1, (int) $request->request->get('quantity', 1));

        $cartItem = new CartItem(
            productId: $product->getId(),
            productName: $product->getName(),
            price: $product->getPrice(),
            quantity: $quantity,
        );

        $this->cartHandler->addToCart($cartItem);
        $this->addFlash('success', sprintf('"%s" a été ajouté au panier.', $product->getName()));

        return $this->redirectToRoute('app_cart_index');
    }

    #[Route('/remove/{id}', name: 'remove', requirements: ['id' => '\d+'])]
    public function remove(int $id): Response
    {
        $this->cartHandler->removeFromCart($id);
        $this->addFlash('info', 'Article supprimé du panier.');

        return $this->redirectToRoute('app_cart_index');
    }

    #[Route('/clear', name: 'clear')]
    public function clear(): Response
    {
        $this->cartHandler->clearCart();
        $this->addFlash('info', 'Le panier a été vidé.');

        return $this->redirectToRoute('app_cart_index');
    }
}
