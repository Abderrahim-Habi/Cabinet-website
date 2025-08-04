<?php

namespace App\DataFixtures;

use App\Entity\BlogPost;
use Faker\Factory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class BlogFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();
        
        for ($i = 0; $i < 20; $i++) {
            $post = new Blog();
            $post->setTitle($faker->sentence(6));
            $post->setContent($faker->paragraphs(5, true));
            $post->setPublishedAt($faker->dateTimeBetween('-1 year'));
            $post->setReadingTime($faker->numberBetween(1, 10).'min read');
            $post->setImage('blog-'.($i+1).'.jpg');
            
            $manager->persist($post);
        }
        
        $manager->flush();
    }
}
