<?php

namespace App\Controller;

use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class OrderController extends AbstractController
{
    #[Route('/orders', name: 'api_orders', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $user = $this->getUser();
        $orders = $em->getRepository(Order::class)->findBy(['user' => $user]);

        $data = array_map(function($order) {
            return [
                'id' => $order->getId(),
                'status' => $order->getStatus(),
                'totalPrice' => $order->getTotalPrice(),
                'deliveryAddress' => $order->getDeliveryAddress(),
                'createdAt' => $order->getCreatedAt()->format('Y-m-d H:i:s'),
            ];
        }, $orders);

        return $this->json($data);
    }

    #[Route('/orders/{id}', name: 'api_order_show', methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): JsonResponse
    {
        $order = $em->getRepository(Order::class)->find($id);

        if (!$order) {
            return $this->json(['message' => 'Commande non trouvée'], 404);
        }

        return $this->json([
            'id' => $order->getId(),
            'status' => $order->getStatus(),
            'totalPrice' => $order->getTotalPrice(),
            'deliveryAddress' => $order->getDeliveryAddress(),
            'createdAt' => $order->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    #[Route('/orders', name: 'api_order_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $user = $this->getUser();

        $order = new Order();
        $order->setStatus('en_cours');
        $order->setTotalPrice($data['totalPrice']);
        $order->setDeliveryAddress($data['deliveryAddress'] ?? '');
        $order->setCreatedAt(new \DateTimeImmutable());
        $order->setUser($user);

        $em->persist($order);
        $em->flush();

        return $this->json([
            'message' => 'Commande créée avec succès',
            'id' => $order->getId(),
            'status' => $order->getStatus(),
        ], 201);
    }

    #[Route('/orders/{id}/status', name: 'api_order_status', methods: ['PUT'])]
    public function updateStatus(int $id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $order = $em->getRepository(Order::class)->find($id);

        if (!$order) {
            return $this->json(['message' => 'Commande non trouvée'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $order->setStatus($data['status']);
        $em->flush();

        return $this->json(['message' => 'Statut mis à jour']);
    }
}