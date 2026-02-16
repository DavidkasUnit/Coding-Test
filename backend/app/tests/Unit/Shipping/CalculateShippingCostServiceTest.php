<?php

namespace App\Tests\Unit\Shipping;

use App\Domains\Shipping\DTO\CalculateShippingDTO;
use App\Domains\Shipping\Enums\CarriersEnum;
use App\Domains\Shipping\Interfaces\CarrierCalculatorInterface;
use App\Domains\Shipping\Registry\CarrierRegistry;
use App\Domains\Shipping\Services\CalculateShippingCostService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\JsonResponse;

final class CalculateShippingCostServiceTest extends TestCase
{
    public function testCalculateReturnsExpectedJsonResponse(): void
    {
        $dto = new CalculateShippingDTO();
        $dto->carrier = CarriersEnum::TransCompany->name;
        $dto->weightKg = 9.5;

        $calculator = $this->createMock(CarrierCalculatorInterface::class);
        $calculator
            ->expects(self::once())
            ->method('calculatePrice')
            ->with(9.5)
            ->willReturn(20);

        $registry = $this->createMock(CarrierRegistry::class);
        $registry
            ->expects(self::once())
            ->method('getCalculatorByCarrier')
            ->with(CarriersEnum::TransCompany)
            ->willReturn($calculator);

        $service = new CalculateShippingCostService($registry);

        $response = $service->calculate($dto);

        self::assertInstanceOf(JsonResponse::class, $response);
        self::assertSame(JsonResponse::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);

        self::assertSame(CarriersEnum::TransCompany->name, $data['carrier']);
        self::assertSame(9.5, $data['weightKg']);
        self::assertSame('EUR', $data['currency']);
        self::assertSame(20, $data['amount']);
    }

    public function testCalculateTrimsAndLowercasesCarrier(): void
    {
        $dto = new CalculateShippingDTO();
        $dto->carrier = '  TRANScompany  ';
        $dto->weightKg = 1.0;

        $calculator = $this->createMock(CarrierCalculatorInterface::class);
        $calculator
            ->expects(self::once())
            ->method('calculatePrice')
            ->with(1.0)
            ->willReturn(20);

        $registry = $this->createMock(CarrierRegistry::class);
        $registry
            ->expects(self::once())
            ->method('getCalculatorByCarrier')
            ->with(CarriersEnum::TransCompany)
            ->willReturn($calculator);

        $service = new CalculateShippingCostService($registry);

        $response = $service->calculate($dto);

        self::assertSame(200, $response->getStatusCode());
    }
}
