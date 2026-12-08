<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        
        $faker = Factory::create();
        $categories = [];

        for ($i=0; $i < 10 ; $i++) { 
           $category = new Category();
           $category->setTitle($faker->jobTitle());
           $category->setDescription($faker->words(4, true));
           $categories[] = $category;

           $manager->persist($category);
        }

        for ($i=0; $i < 20; $i++) { 
            $article = new Article();
            $article->setTitle($faker->sentences(2, true));
            $article->setDescription($faker->words(5, true));
            $article->setCategory($faker->randomElement($categories));

            $manager->persist($article);
        }

        $manager->flush();
    }
}
