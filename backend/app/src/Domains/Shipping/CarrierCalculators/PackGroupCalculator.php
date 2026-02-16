<?php

namespace App\Domains\Shipping\CarrierCalculators;

use App\Domains\Shipping\Enums\CarriersEnum;
use App\Domains\Shipping\Interfaces\CarrierCalculatorInterface;

class PackGroupCalculator implements CarrierCalculatorInterface
{
    public function carrier(): CarriersEnum
    {
        return CarriersEnum::PackGroup;
    }

    public function calculatePrice(float $weightKg): int
    {
        return intval(ceil($weightKg));
    }
}
