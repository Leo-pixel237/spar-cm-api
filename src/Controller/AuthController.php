<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;

#[Route('/api')]
class AuthController extends AbstractController
{
    #[Route('/register', name: 'api_register', methods: ['POST'])]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['phone']) || !isset($data['password'])) {
            return $this->json([
                'message' => 'Téléphone et mot de passe requis'
            ], 400);
        }

        // Vérifier si l'utilisateur existe déjà
        $existing = $em->getRepository(User::class)->findOneBy(['phone' => $data['phone']]);
        if ($existing) {
            return $this->json([
                'message' => 'Ce numéro est déjà utilisé'
            ], 400);
        }

        $user = new User();
        $user->setPhone($data['phone']);
        $user->setPassword($hasher->hashPassword($user, $data['password']));

        if (isset($data['name'])) {
            $user->setName($data['name']);
        }

        $em->persist($user);
        $em->flush();

        return $this->json([
            'message' => 'Compte créé avec succès',
            'user' => [
                'id' => $user->getId(),
                'phone' => $user->getPhone(),
            ]
        ], 201);
    }

    #[Route('/login', name: 'api_login', methods: ['POST'])]
    public function login(): JsonResponse
    {
        // Cette route est gérée par JWT automatiquement
        return $this->json(['message' => 'Utilisez /api/login_check']);
    }

    #[Route('/profile', name: 'api_profile', methods: ['GET'])]
    public function profile(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['message' => 'Non authentifié'], 401);
        }

        return $this->json([
            'id' => $user->getId(),
            'phone' => $user->getPhone(),
            'name' => $user->getName() ?? 'Utilisateur',
        ]);
    }
}