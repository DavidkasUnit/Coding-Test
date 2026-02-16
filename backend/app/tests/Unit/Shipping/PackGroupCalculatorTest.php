<?php

namespace App\Tests\Unit\Shipping;

use App\Domains\Shipping\CarrierCalculators\PackGroupCalculator;
use PHPUnit\Framework\TestCase;

final class PackGroupCalculatorTest extends TestCase
{
    /**
     * @dataProvider weightProvider
     */
    public function testPackGroupPricingLogic(float $weightKg, int $expected): void
    {
        $calc = new PackGroupCalculator();
        self::assertSame($expected, $calc->calculatePrice($weightKg));
    }

    public static function weightProvider(): array
    {
        return [
            '1kg' => [1.0, 1],
            '2kg' => [2.0, 2],
            '2.1kg -> ceil' => [2.1, 3],
            '9.5kg -> ceil' => [9.5, 10],
        ];
    }
}
