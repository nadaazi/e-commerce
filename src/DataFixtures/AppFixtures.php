<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categoriesData = [
            ['Electronics', 'electronics', 'Découvrez la dernière technologie et électronique.'],
            ['Fashion', 'fashion', 'Vêtements et accessoires tendance pour toutes les occasions.'],
            ['Home & Garden', 'home-garden', 'Tout pour embellir votre maison et votre jardin.'],
            ['Sports & Fitness', 'sports-fitness', 'Équipements sportifs pour tous les niveaux.'],
            ['Books', 'books', 'Romans, guides techniques et bien plus encore.'],
            ['Beauty & Health', 'beauty-health', 'Prenez soin de vous avec nos produits beauté et santé.'],
            ['Toys & Games', 'toys-games', 'Des jouets et jeux pour petits et grands.'],
            ['Automotive', 'automotive', 'Accessoires et pièces pour votre véhicule.'],
            ['Pet Accessories', 'pet-accessories', 'Tout ce dont vos animaux ont besoin.'],
        ];

        $categories = [];
        foreach ($categoriesData as [$name, $slug, $description]) {
            $category = new Category();
            $category->setName($name)->setSlug($slug)->setDescription($description);
            $manager->persist($category);
            $categories[$slug] = $category;
        }

        $productsData = [
            ['Wireless Headphones', 79.99, 'WH-2024-001', 'electronics', 'Advanced noise cancellation technology, comfortable over-ear design, and up to 30 hours of battery life.'],
            ['Bluetooth Speaker', 59.99, 'EL-2024-002', 'electronics', 'Portable Bluetooth speaker with 360° sound and waterproof design.'],
            ['Wireless Mouse', 29.99, 'EL-2024-003', 'electronics', 'Ergonomic wireless mouse with precision tracking and long battery life.'],
            ['Mechanical Keyboard', 89.99, 'EL-2024-004', 'electronics', 'Mechanical keyboard with RGB backlighting and tactile switches.'],
            ['Smartphone Stand', 19.99, 'EL-2024-005', 'electronics', 'Adjustable and foldable smartphone stand for desk use.'],
            ['Webcam HD 1080p', 49.99, 'EL-2024-006', 'electronics', 'HD webcam with built-in microphone, perfect for video calls.'],
            ['USB-C Cable 2m', 12.99, 'EL-2024-007', 'electronics', 'Braided USB-C cable with fast charging support.'],
            ['Power Bank 20000mAh', 39.99, 'EL-2024-008', 'electronics', 'High capacity power bank with dual USB ports.'],
            ['Classic Leather Jacket', 149.99, 'FJ-2024-001', 'fashion', 'Premium quality genuine leather jacket with classic design.'],
            ['Yoga Mat Premium', 29.99, 'SF-2024-001', 'sports-fitness', 'Premium non-slip yoga mat, 6mm thick, for all fitness levels.'],
            ['Running Shoes Pro', 89.99, 'SF-2024-002', 'sports-fitness', 'Lightweight running shoes with superior cushioning.'],
            ['Smart Plant Sensor', 34.99, 'HG-2024-001', 'home-garden', 'Monitor your plant health with smart Bluetooth sensor technology.'],
            ['Web Development Guide', 24.99, 'BK-2024-001', 'books', 'Complete guide to modern web development with PHP and Symfony.'],
            ['Symfony 7 in Action', 34.99, 'BK-2024-002', 'books', 'Master Symfony 7 with this comprehensive practical guide.'],
            ['Face Cream SPF 50', 22.50, 'BH-2024-001', 'beauty-health', 'Daily moisturizing face cream with SPF 50 sun protection.'],
            ['LEGO Classic Set', 45.00, 'TG-2024-001', 'toys-games', 'Creative LEGO classic set with 1000+ pieces for all ages.'],
            ['Car Phone Holder', 18.99, 'AU-2024-001', 'automotive', 'Universal magnetic car phone holder for dashboard or windshield.'],
            ['Pet Water Fountain', 32.00, 'PA-2024-001', 'pet-accessories', 'Automatic pet water fountain with filter, 2L capacity.'],
        ];

        foreach ($productsData as [$name, $price, $sku, $categorySlug, $description]) {
            $product = new Product();
            $product
                ->setName($name)
                ->setPrice($price)
                ->setSku($sku)
                ->setDescription($description)
                ->setInStock(true)
                ->setCategory($categories[$categorySlug]);
            $manager->persist($product);
        }

        $manager->flush();
    }
}
