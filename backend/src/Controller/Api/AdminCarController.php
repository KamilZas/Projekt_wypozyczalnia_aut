<?php

namespace App\Controller\Api;

use App\Entity\Car;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class AdminCarController extends AbstractController
{
    #[Route('/api/admin/cars/{id}/price', methods: ['POST'])]
    public function updatePrice(int $id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $car = $em->getRepository(Car::class)->find($id);

        if (!$car) {
            return $this->json(['error' => 'Nie znaleziono samochodu.'], 404);
        }

        $payload = json_decode($request->getContent(), true);
        $price = $payload['pricePerDay'] ?? null;

        if ($price === null || filter_var($price, FILTER_VALIDATE_INT) === false) {
            return $this->json(['error' => 'Cena musi być liczbą całkowitą.'], 400);
        }

        $priceValue = (int) $price;

        if ($priceValue < 0) {
            return $this->json(['error' => 'Cena musi być większa lub równa zero.'], 400);
        }

        $car->setPricePerDay((float) $priceValue);
        $em->flush();

        return $this->json([
            'id' => $car->getId(),
            'pricePerDay' => $car->getPricePerDay(),
        ]);
    }
}
