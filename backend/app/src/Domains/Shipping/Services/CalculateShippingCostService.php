<?php

namespace App\Domains\Shipping\Services;

use App\Domains\Shipping\DTO\CalculateShippingDTO;
use App\Domains\Shipping\Enums\CarriersEnum;
use App\Domains\Shipping\Registry\CarrierRegistry;
use Symfony\Component\HttpFoundation\JsonResponse;

class CalculateShippingCostService
{
    public function __construct(private CarrierRegistry $registry) {}

    public function calculate(CalculateShippingDTO $dto): JsonResponse
    {
        $carrier = CarriersEnum::from(strtolower(trim($dto->carrier)));
        $price = $this->registry->getCalculatorByCarrier($carrier)->calculatePrice($dto->weightKg);
        return $this->prepareToResponse($carrier, $price, $dto->weightKg);
    }

    private function prepareToResponse(CarriersEnum $carrier, int $price, $weight): JsonResponse {
        return new JsonResponse([
            'carrier' => $carrier->name,
            'weightKg' => $weight,
            'currency' => 'EUR',
            'amount' => $price,
        ], JsonResponse::HTTP_OK);
    }
}
