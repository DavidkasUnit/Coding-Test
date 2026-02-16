<?php

namespace App\Tests\Unit\Shipping;

use App\Domains\Shipping\CarrierCalculators\PackGroupCalculator;
use App\Domains\Shipping\CarrierCalculators\TransCompanyCalculator;
use App\Domains\Shipping\Enums\CarriersEnum;
use App\Domains\Shipping\Exceptions\UnknownCarrierException;
use App\Domains\Shipping\Registry\CarrierRegistry;
use PHPUnit\Framework\TestCase;

final class CarrierRegistryTest extends TestCase
{
    public function testGetCalculatorByCarrierReturnsCorrectCalculator(): void
    {
        $registry = new CarrierRegistry([
            new TransCompanyCalculator(),
            new PackGroupCalculator(),
        ]);

        $calc = $registry->getCalculatorByCarrier(CarriersEnum::TransCompany);
        self::assertInstanceOf(TransCompanyCalculator::class, $calc);
    }

    public function testGetCalculatorByCarrierThrowsUnknownCarrierException(): void
    {
        $registry = new CarrierRegistry([new TransCompanyCalculator()]);

        $this->expectException(UnknownCarrierException::class);
        $registry->getCalculatorByCarrier(CarriersEnum::PackGroup);
    }

    public function testSupportedReturnsCarriersName(): void
    {
        $registry = new CarrierRegistry([
            new TransCompanyCalculator(),
            new PackGroupCalculator(),
        ]);

        $supported = $registry->supported();
        sort($supported);

        self::assertSame([CarriersEnum::PackGroup->name, CarriersEnum::TransCompany->name], $supported);
    }
}
