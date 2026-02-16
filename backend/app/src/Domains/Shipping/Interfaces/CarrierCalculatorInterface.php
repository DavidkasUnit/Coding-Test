<?php

namespace App\Domains\Shipping\Interfaces;

use App\Domains\Shipping\Enums\CarriersEnum;

interface CarrierCalculatorInterface
{
    public function carrier(): CarriersEnum;

    public function calculatePrice(float $weightKg): int;
}
