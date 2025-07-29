<?php
namespace App\Controller;

use App\Services\Service;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestController extends AbstractController{
    
    #[Route('/home', name: 'app_home', methods: ['GET'])]
    public function home(): Response
    {
        $testimonials = [
            [
                'name' => "Alice Dupont",
                'text' => "Un service exceptionnel, j'ai été très bien accueillie et soignée.",
                'rating' => 5
            ],
            [
                'name' => "Jean Martin",
                'text' => "Le Dr. Elmehraoui est très compétent et à l'écoute. Je recommande vivement.",
                'rating' => 4
            ],
            [
                'name' => "Sophie Bernard",
                'text' => "Une expérience très positive, le personnel est très professionnel.",
                'rating' => 5
            ],
            [
                'name' => "Marc Lefevre",
                'text' => "J'ai apprécié la clarté des explications et le suivi personnalisé.",
                'rating' => 4
            ]
        ];
        return $this->render('home.html.twig',[
            'testimonials' => $testimonials,
            'current_index' => 0,
        ]);
    }
    #[Route('/about', name: 'app_about', methods: ['GET'])]
    public function about(): Response
    {
        return $this->render('about.html.twig');
    }
    #[Route('/contact', name: 'app_contact', methods: ['GET'])]
    public function contact(): Response
    {
        return $this->render('contact.html.twig');
    }
    #[Route('/services', name: 'app_services', methods: ['GET'])]
    public function services(Service $service): Response
    {
        return $this->render('services.html.twig', [
            'services' => $service->getServices(),
            'activeService' => 1,
        ]);
    }



}

