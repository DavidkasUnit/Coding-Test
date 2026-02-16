<?php

namespace App\Domains\Shipping\CarrierCalculators;

use App\Domains\Shipping\Enums\CarriersEnum;
use App\Domains\Shipping\Interfaces\CarrierCalculatorInterface;

class TransCompanyCalculator implements CarrierCalculatorInterface
{
    public function carrier(): CarriersEnum
    {
        return CarriersEnum::TransCompany;
    }

    public function calculatePrice(float $weightKg): int
    {
        return ($weightKg <= 10.0) ? 20 : 100;
    }
}
