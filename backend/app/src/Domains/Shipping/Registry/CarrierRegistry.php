<?php

namespace App\Domains\Shipping\Registry;

use App\Domains\Shipping\Enums\CarriersEnum;
use App\Domains\Shipping\Exceptions\UnknownCarrierException;
use App\Domains\Shipping\Interfaces\CarrierCalculatorInterface;

class CarrierRegistry
{
    /** @var array<string, CarrierCalculatorInterface> */
    private array $map = [];

    /** @param iterable<CarrierCalculatorInterface> $calculators */
    public function __construct(iterable $calculators)
    {
        foreach ($calculators as $calculator) {
            $this->map[$calculator->carrier()->name] = $calculator;
        }
    }

    public function getCalculatorByCarrier(CarriersEnum $carrier): CarrierCalculatorInterface
    {
        $key = $carrier->name;

        if (!isset($this->map[$key])) {
            throw new UnknownCarrierException($key);
        }

        return $this->map[$key];
    }

    /** @return string[] */
    public function supported(): array
    {
        return array_keys($this->map);
    }
}
