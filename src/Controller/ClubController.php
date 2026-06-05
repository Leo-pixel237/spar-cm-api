<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/club')]
class ClubController extends AbstractController
{
    #[Route('/points', name: 'api_club_points', methods: ['GET'])]
    public function points(): JsonResponse
    {
        return $this->json([
            'points' => 12450,
            'level' => 'Gold',
            'totalSpent' => 124500,
            'nextLevel' => 'Platinum',
            'pointsToNextLevel' => 2550,
        ]);
    }

    #[Route('/rewards', name: 'api_club_rewards', methods: ['GET'])]
    public function rewards(): JsonResponse
    {
        return $this->json([
            'rewards' => [
                ['id' => 1, 'name' => 'Réduction 5%', 'points' => 500],
                ['id' => 2, 'name' => 'Livraison gratuite', 'points' => 1000],
                ['id' => 3, 'name' => 'Bon d\'achat 2000 FCFA', 'points' => 2000],
            ]
        ]);
    }

    #[Route('/history', name: 'api_club_history', methods: ['GET'])]
    public function history(): JsonResponse
    {
        return $this->json([
            'history' => [
                ['date' => '2026-05-10', 'description' => 'Achat en magasin', 'points' => 120],
                ['date' => '2026-05-08', 'description' => 'Achat en ligne', 'points' => 85],
                ['date' => '2026-05-05', 'description' => 'Bonus anniversaire', 'points' => 500],
            ]
        ]);
    }
}