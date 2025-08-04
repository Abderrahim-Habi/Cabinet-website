<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request, MailerInterface $mailer): Response
    {
        if ($request->isMethod('POST')) {
            $nom = trim($request->request->get('nom'));
            $email = trim($request->request->get('email'));
            $message = trim($request->request->get('message'));
            $telephone = trim($request->request->get('telephone'));

            // Validation
            if (empty($nom) || empty($email) || empty($message) || empty($telephone)) {
                $this->addFlash('error', 'Tous les champs sont obligatoires.');
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->addFlash('error', 'L\'email saisi est invalide.');
            } elseif (!preg_match('/^[0-9]{10}$/', $telephone)) {
                $this->addFlash('error', 'Le numéro de téléphone doit contenir 10 chiffres.');
            } else {
                try {
                    // Envoi d'email (exemple)
                    $email = (new Email())
                        ->from($email)
                        ->to('contact@dr-ELMEHRAOUI-Ouafae.ma')
                        ->subject("Nouveau message de $nom")
                        ->text($message);
                        // ->text("De: $nom\nEmail: $email\nTéléphone: $telephone\n\nMessage:\n$message");

                    $mailer->send($email);

                    $this->addFlash('success', 'Merci pour votre message ! Nous vous répondrons dès que possible.');
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Une erreur est survenue lors de l\'envoi de votre message.');
                }
            }
        }

        return $this->render('contact/index.html.twig');
    }
}
