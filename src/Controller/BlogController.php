<?php
namespace App\Controller;

use App\Entity\Blog;
use App\Repository\BlogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BlogController extends AbstractController
{
   #[Route('/blog', name: 'blog_index')]
    public function index(BlogPostRepository $repository): Response
    {
        $posts = $repository->findBy([], ['publishedAt' => 'DESC']);
        
        return $this->render('blog/index.html.twig', [
            'posts' => $posts
        ]);
    }

    #[Route('/blog/{slug}', name: 'blog_show')]
    public function show(BlogPost $post): Response
    {
        return $this->render('blog/show.html.twig', [
            'post' => $post
        ]);
    }
}
