<?php

namespace App\Domains\Shipping\Exceptions;

class UnknownCarrierException extends \RuntimeException
{
    public function __construct(string $carrier)
    {
        parent::__construct(sprintf('Unsupported carrier: "%s"', $carrier));
    }
}
