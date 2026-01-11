<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FrontendController extends AbstractController
{
    #[Route('/', name: 'spa_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->serveSpa();
    }

    #[Route('/{path}', name: 'spa_fallback', methods: ['GET'], requirements: ['path' => '^(?!api).+'], priority: -10)]
    public function fallback(): Response
    {
        return $this->serveSpa();
    }

    private function serveSpa(): Response
    {
        $path = $this->getParameter('kernel.project_dir') . '/public/spa/index.html';

        if (!is_file($path)) {
            return new Response('SPA build not found. Run the frontend build first.', Response::HTTP_NOT_FOUND);
        }

        return new BinaryFileResponse($path);
    }
}
