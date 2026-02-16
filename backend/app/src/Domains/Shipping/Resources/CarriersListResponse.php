<?php

namespace App\Domains\Shipping\Resources;

use App\Domains\Shipping\Enums\CarriersEnum;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'CarriersListResponse',
    properties: [
        new OA\Property(
            property: 'carriers',
            type: 'array',
            items: new OA\Items(type: 'string', enum: CarriersEnum::class),
            example: ['transcompany', 'packgroup']
        ),
    ],
    type: 'object'
)]
final class CarriersListResponse {}
