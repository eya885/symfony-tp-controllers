<?php
// src/Controller/ServiceController.php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ServiceController extends AbstractController
{
    // Route pour afficher un service en fonction du nom passé dans l'URL
    #[Route('/service/{name}', name: 'app_service_show')]
    public function showService(string $name): Response
    {
        // On envoie la variable 'name' à Twig
        return $this->render('service/showService.html.twig', [
            'name' => $name,
        ]);
    }

    // Route pour rediriger vers la page d'accueil (HomeController)
    #[Route('/service/go-to-index', name: 'app_service_go_to_index')]
    public function goToIndex(): Response
    {
        // 'app_home' doit être le nom de la route de HomeController::index()
        return $this->redirectToRoute('app_home');
    }
}
