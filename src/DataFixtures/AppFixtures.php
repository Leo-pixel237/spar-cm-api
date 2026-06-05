<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // Créer un utilisateur test
        $user = new User();
        $user->setPhone('+237612345678');
        $user->setName('Patrick Tchoua');
        $user->setPassword($this->hasher->hashPassword($user, 'password123'));
        $manager->persist($user);

        // Créer les catégories
        $categories = [
            ['name' => 'Fruits & Légumes', 'emoji' => '🍅', 'color' => '#FFF8E1'],
            ['name' => 'Épicerie', 'emoji' => '🌶️', 'color' => '#FFF3E0'],
            ['name' => 'Boissons', 'emoji' => '🍺', 'color' => '#E3F2FD'],
            ['name' => 'Viandes & Poissons', 'emoji' => '🥩', 'color' => '#FCE4EC'],
            ['name' => 'Produits frais', 'emoji' => '🥚', 'color' => '#F3E5F5'],
            ['name' => 'Maison & Hygiène', 'emoji' => '🧴', 'color' => '#E8F5E9'],
            ['name' => 'Biscuits & Snacks', 'emoji' => '🍪', 'color' => '#FFF8E1'],
        ];

        foreach ($categories as $cat) {
            $category = new Category();
            $category->setName($cat['name']);
            $category->setEmoji($cat['emoji']);
            $category->setColor($cat['color']);
            $manager->persist($category);
        }

        // Créer les produits
        $products = [
            ['name' => 'Tomate ronde', 'price' => 1200, 'emoji' => '🍅', 'quantity' => '1 kg', 'isPromo' => false],
            ['name' => 'Banane plantain', 'price' => 800, 'emoji' => '🍌', 'quantity' => '1 kg', 'isPromo' => false],
            ['name' => 'Orange locale', 'price' => 1500, 'emoji' => '🍊', 'quantity' => '1 kg', 'isPromo' => false],
            ['name' => 'Salade verte', 'price' => 600, 'emoji' => '🥬', 'quantity' => 'Pièce', 'isPromo' => false],
            ['name' => 'Carotte', 'price' => 900, 'emoji' => '🥕', 'quantity' => '1 kg', 'isPromo' => false],
            ['name' => 'Concombre', 'price' => 500, 'emoji' => '🥒', 'quantity' => 'Pièce', 'isPromo' => false],
            ['name' => 'Riz Parfumé', 'price' => 4000, 'emoji' => '🌾', 'quantity' => '5 kg', 'isPromo' => true, 'promoPrice' => 3200],
            ['name' => 'Huile Elio', 'price' => 3000, 'emoji' => '🫙', 'quantity' => '2 L', 'isPromo' => true, 'promoPrice' => 2550],
            ['name' => 'Lait Candia', 'price' => 1400, 'emoji' => '🥛', 'quantity' => '1 L', 'isPromo' => true, 'promoPrice' => 1050],
            ['name' => 'Sardine', 'price' => 800, 'emoji' => '🐟', 'quantity' => '425 g', 'isPromo' => true, 'promoPrice' => 720],
            ['name' => 'Bière 33', 'price' => 500, 'emoji' => '🍺', 'quantity' => '33 cl', 'isPromo' => true, 'promoPrice' => 440],
            ['name' => 'Jus de fruit', 'price' => 1000, 'emoji' => '🧃', 'quantity' => '1 L', 'isPromo' => true, 'promoPrice' => 920],
        ];

        foreach ($products as $prod) {
            $product = new Product();
            $product->setName($prod['name']);
            $product->setPrice($prod['price']);
            $product->setEmoji($prod['emoji']);
            $product->setQuantity($prod['quantity']);
            $product->setIsPromo($prod['isPromo']);
            $product->setPromoPrice($prod['promoPrice'] ?? null);
            $product->setDescription('Produit frais disponible chez SPAR Cameroun');
            $manager->persist($product);
        }

        $manager->flush();
    }
}