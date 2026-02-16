<?php

namespace App\Http\Controllers\Api\V1\Shipping;

use App\Attributes\OpenApi\Responses\BaseResponse;
use App\Attributes\OpenApi\Responses\ErrorResponse;
use App\Attributes\OpenApi\Responses\ValidationExceptionResponse;
use App\Domains\Shipping\DTO\CalculateShippingDTO;
use App\Domains\Shipping\Registry\CarrierRegistry;
use App\Domains\Shipping\Resources\CarriersListResponse;
use App\Domains\Shipping\Resources\ShippingPriceResponse;
use App\Domains\Shipping\Services\CalculateShippingCostService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Shipping')]
final class ShippingController extends AbstractController
{
    #[Route('/api/v1/shipping/price', name: 'api_v1_shipping_price', methods: ['POST'])]
    #[OA\Post(
        path: '/api/v1/shipping/price',
        summary: 'Calculate shipping price for selected carrier',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/CalculateShippingDTO')
        ),
        responses: [
            new BaseResponse(ShippingPriceResponse::class, 200),
            new ErrorResponse(400, 'Invalid JSON body'),
            new ErrorResponse(404, 'Unknown carrier'),
            new ValidationExceptionResponse(),
        ]
    )]
    public function price(
        #[MapRequestPayload] CalculateShippingDTO $dto,
        CalculateShippingCostService $service
    ): JsonResponse {
        return $service->calculate($dto);
    }

    #[Route('/api/v1/shipping/carriers', name: 'api_v1_shipping_carriers', methods: ['GET'])]
    #[OA\Get(
        path: '/api/v1/shipping/carriers',
        summary: 'List supported carriers',
        responses: [
            new BaseResponse(CarriersListResponse::class, 200),
        ]
    )]
    public function getCarriers(
        CarrierRegistry $registry
    ): JsonResponse
    {
        return new JsonResponse([
            'carriers' => $registry->supported(),
        ]);
    }
}
