<?php
namespace App\Controller;

use App\Services\Service;
use App\Services\ServiceProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestController extends AbstractController{
    
    #[Route('/home', name: 'app_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('home.html.twig');
    }
    #[Route('/services/{slug}', name: 'app_services_details', methods: ['GET'])]
    public function services(string $slug,ServiceProvider $service): Response
    {
        if (!array_key_exists($slug, $service->getServices())) {
        throw $this->createNotFoundException('Service not found.');
        }
        $services = $service->getServices();
        $images = $service->getImages();
        return $this->render('services/details/detail.html.twig', [
            'services' => $services[$slug],
            'images' => $images[$slug],
        ]);
    }
    #[Route('/services', name: 'app_services', methods: ['GET'])]
    public function service(): Response
    {
        return $this->render('service.html.twig');
    }

}

