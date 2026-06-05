<?php

namespace App\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class ProductController extends AbstractController
{
    #[Route('/products', name: 'api_products', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $products = $em->getRepository(Product::class)->findAll();

        $data = array_map(function($product) {
            return [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'description' => $product->getDescription(),
                'price' => $product->getPrice(),
                'emoji' => $product->getEmoji(),
                'quantity' => $product->getQuantity(),
                'isPromo' => $product->isPromo(),
                'promoPrice' => $product->getPromoPrice(),
            ];
        }, $products);

        return $this->json($data);
    }

    #[Route('/products/promotions', name: 'api_products_promotions', methods: ['GET'])]
    public function promotions(EntityManagerInterface $em): JsonResponse
    {
        $products = $em->getRepository(Product::class)->findBy(['isPromo' => true]);

        $data = array_map(function($product) {
            return [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'price' => $product->getPrice(),
                'emoji' => $product->getEmoji(),
                'quantity' => $product->getQuantity(),
                'isPromo' => $product->isPromo(),
                'promoPrice' => $product->getPromoPrice(),
            ];
        }, $products);

        return $this->json($data);
    }

    #[Route('/products/{id}', name: 'api_product_show', methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): JsonResponse
    {
        $product = $em->getRepository(Product::class)->find($id);

        if (!$product) {
            return $this->json(['message' => 'Produit non trouvé'], 404);
        }

        return $this->json([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'price' => $product->getPrice(),
            'emoji' => $product->getEmoji(),
            'quantity' => $product->getQuantity(),
            'isPromo' => $product->isPromo(),
            'promoPrice' => $product->getPromoPrice(),
        ]);
    }

    #[Route('/products', name: 'api_product_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $product = new Product();
        $product->setName($data['name']);
        $product->setDescription($data['description'] ?? null);
        $product->setPrice($data['price']);
        $product->setEmoji($data['emoji'] ?? '🛒');
        $product->setQuantity($data['quantity'] ?? '1 pièce');
        $product->setIsPromo($data['isPromo'] ?? false);
        $product->setPromoPrice($data['promoPrice'] ?? null);

        $em->persist($product);
        $em->flush();

        return $this->json([
            'message' => 'Produit créé avec succès',
            'id' => $product->getId()
        ], 201);
    }

    #[Route('/products/{id}', name: 'api_product_update', methods: ['PUT'])]
    public function update(int $id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $product = $em->getRepository(Product::class)->find($id);

        if (!$product) {
            return $this->json(['message' => 'Produit non trouvé'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['name'])) $product->setName($data['name']);
        if (isset($data['price'])) $product->setPrice($data['price']);
        if (isset($data['emoji'])) $product->setEmoji($data['emoji']);
        if (isset($data['isPromo'])) $product->setIsPromo($data['isPromo']);
        if (isset($data['promoPrice'])) $product->setPromoPrice($data['promoPrice']);

        $em->flush();

        return $this->json(['message' => 'Produit mis à jour']);
    }

    #[Route('/products/{id}', name: 'api_product_delete', methods: ['DELETE'])]
    public function delete(int $id, EntityManagerInterface $em): JsonResponse
    {
        $product = $em->getRepository(Product::class)->find($id);

        if (!$product) {
            return $this->json(['message' => 'Produit non trouvé'], 404);
        }

        $em->remove($product);
        $em->flush();

        return $this->json(['message' => 'Produit supprimé']);
    }
}