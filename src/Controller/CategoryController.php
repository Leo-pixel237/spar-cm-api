<?php

namespace App\Controller;

use App\Entity\Category;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class CategoryController extends AbstractController
{
    #[Route('/categories', name: 'api_categories', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $categories = $em->getRepository(Category::class)->findAll();

        $data = array_map(function($category) {
            return [
                'id' => $category->getId(),
                'name' => $category->getName(),
                'emoji' => $category->getEmoji(),
                'color' => $category->getColor(),
            ];
        }, $categories);

        return $this->json($data);
    }

    #[Route('/categories/{id}', name: 'api_category_show', methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): JsonResponse
    {
        $category = $em->getRepository(Category::class)->find($id);

        if (!$category) {
            return $this->json(['message' => 'Catégorie non trouvée'], 404);
        }

        return $this->json([
            'id' => $category->getId(),
            'name' => $category->getName(),
            'emoji' => $category->getEmoji(),
            'color' => $category->getColor(),
        ]);
    }

    #[Route('/categories', name: 'api_category_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $category = new Category();
        $category->setName($data['name']);
        $category->setEmoji($data['emoji'] ?? '🛒');
        $category->setColor($data['color'] ?? '#1B4D35');

        $em->persist($category);
        $em->flush();

        return $this->json([
            'message' => 'Catégorie créée',
            'id' => $category->getId()
        ], 201);
    }
}