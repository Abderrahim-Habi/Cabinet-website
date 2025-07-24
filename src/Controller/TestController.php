<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestController extends AbstractController{
    
    #[Route('/home', name: 'home', methods: ['GET'])]
    public function home(): Response
    {
        $posts = [
            ['id' => 1, 'title' => 'Premier article', 'content' => 'Contenu du premier article'],
            ['id' => 2, 'title' => 'Deuxième article', 'content' => 'Contenu du deuxième article'],
        ];
        return $this->render('home.html.twig', [
        'posts' => $posts,
        ]);
    }    

}

