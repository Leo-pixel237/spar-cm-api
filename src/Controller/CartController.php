<?php

namespace App\Controller;

use App\Entity\CartItem;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class CartController extends AbstractController
{
    #[Route('/cart', name: 'api_cart', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        $items = $em->getRepository(CartItem::class)->findBy(['user' => $user]);

        $data = array_map(function($item) {
            return [
                'id' => $item->getId(),
                'quantity' => $item->getQuantity(),
                'unitPrice' => $item->getUnitPrice(),
                'total' => $item->getQuantity() * $item->getUnitPrice(),
            ];
        }, $items);

        $subtotal = array_sum(array_column($data, 'total'));

        return $this->json([
            'items' => $data,
            'subtotal' => $subtotal,
            'deliveryFee' => 500,
            'total' => $subtotal + 500,
        ]);
    }

    #[Route('/cart/add', name: 'api_cart_add', methods: ['POST'])]
    public function add(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $user = $this->getUser();

        $product = $em->getRepository(Product::class)->find($data['productId']);
        if (!$product) {
            return $this->json(['message' => 'Produit non trouvé'], 404);
        }

        // Vérifier si l'article est déjà dans le panier
        $existingItem = $em->getRepository(CartItem::class)->findOneBy([
            'user' => $user,
            'product' => $product
        ]);

        if ($existingItem) {
            $existingItem->setQuantity($existingItem->getQuantity() + 1);
        } else {
            $item = new CartItem();
            $item->setQuantity(1);
            $item->setUnitPrice($product->getPrice());
            $em->persist($item);
        }

        $em->flush();

        return $this->json(['message' => 'Produit ajouté au panier'], 201);
    }

    #[Route('/cart/{id}', name: 'api_cart_update', methods: ['PUT'])]
    public function update(int $id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $item = $em->getRepository(CartItem::class)->find($id);

        if (!$item) {
            return $this->json(['message' => 'Article non trouvé'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $item->setQuantity($data['quantity']);

        if ($data['quantity'] <= 0) {
            $em->remove($item);
        }

        $em->flush();

        return $this->json(['message' => 'Panier mis à jour']);
    }

    #[Route('/cart/{id}', name: 'api_cart_delete', methods: ['DELETE'])]
    public function delete(int $id, EntityManagerInterface $em): JsonResponse
    {
        $item = $em->getRepository(CartItem::class)->find($id);

        if (!$item) {
            return $this->json(['message' => 'Article non trouvé'], 404);
        }

        $em->remove($item);
        $em->flush();

        return $this->json(['message' => 'Article supprimé du panier']);
    }
}