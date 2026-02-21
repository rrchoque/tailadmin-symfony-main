<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlankController extends AbstractController
{
    #[Route('/blank', name: 'app_blank')]
    public function index(): Response
    {
        return $this->render('blank/index.html.twig', [
            'controller_name' => 'BlankController',
        ]);
    }
}
