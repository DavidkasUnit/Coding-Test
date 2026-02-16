<?php
namespace App\Domains\Shipping\Enums;

use App\Domains\Shared\Traits\Enums\LabelableTrait;
use OpenApi\Attributes as OA;

#[OA\Schema(type: 'string')]
enum CarriersEnum: string {

    use LabelableTrait;

    case TransCompany = 'transcompany';
    case PackGroup = 'packgroup';
}
