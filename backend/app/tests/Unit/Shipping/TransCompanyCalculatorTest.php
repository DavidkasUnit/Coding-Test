<?php

namespace App\Tests\Unit\Shipping;

use App\Domains\Shipping\CarrierCalculators\TransCompanyCalculator;
use PHPUnit\Framework\TestCase;

final class TransCompanyCalculatorTest extends TestCase
{
    /**
     * @dataProvider weightProvider
     */
    public function testTransCompanyPricingLogic(float $weightKg, int $expected): void
    {
        $calc = new TransCompanyCalculator();
        self::assertSame($expected, $calc->calculatePrice($weightKg));
    }

    public static function weightProvider(): array
    {
        return [
            'below 10' => [9.9, 20],
            'exact 10' => [10.0, 20],
            'above 10' => [10.1, 100],
        ];
    }
}
