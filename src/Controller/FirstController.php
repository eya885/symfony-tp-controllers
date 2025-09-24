<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/first', name: 'app_global')]
class FirstController extends AbstractController
{
    #[Route('/affiche', name: 'app_first')]
    public function afficher(): Response
    {
        // On peut passer un tableau vide si on n’a pas de variable à Twig
        return $this->render('first/index.html.twig', [
            'message' => 'Bonjour 3'
        ]);
    }
}
