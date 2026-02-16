<?php

namespace App\Domains\Shipping\Resources;

use App\Domains\Shipping\Enums\CarriersEnum;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ShippingPriceResponse',
    properties: [
        new OA\Property('carrier',type: CarriersEnum::class,  example: CarriersEnum::PackGroup->name),
        new OA\Property('weightKg', type: 'number', format: 'float'),
        new OA\Property('currency', type: 'string'),
        new OA\Property('amount', type: 'integer'),
    ],
)]
final class ShippingPriceResponse {}
