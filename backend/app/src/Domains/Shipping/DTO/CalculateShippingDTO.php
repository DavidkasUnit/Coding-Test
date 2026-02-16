<?php

namespace App\Domains\Shipping\DTO;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;
use App\Domains\Shipping\Enums\CarriersEnum;

#[OA\Schema(
    schema: 'CalculateShippingDTO',
    required: ['carrier', 'weightKg'],
    properties: [
        new OA\Property('carrier', enum: CarriersEnum::class, example: CarriersEnum::PackGroup->name),
        new OA\Property(property: 'weightKg', type: 'number', format: 'float', example: 9.5),
    ]
)]
class CalculateShippingDTO
{
    #[Assert\NotBlank(message: 'carrier is required')]
    #[Assert\Choice(callback: [CarriersEnum::class, 'list'], message: 'carrier must be one of: {{ choices }}')]
    public string $carrier = '';

    #[Assert\NotNull(message: 'weight is required')]
    #[Assert\Type(type: 'numeric', message: 'weight must be numeric')]
    #[Assert\Positive(message: 'weight must be > 0')]
    #[Assert\LessThanOrEqual(value: 100000, message: 'weight is too large')]
    public float $weightKg = 0.0;
}
