<?php

namespace App\Domains\Shared\Traits\Enums;

use Symfony\Component\String\UnicodeString;

/**
 * @mixin \BackedEnum
 * @method static array cases()
 */
trait LabelableTrait
{
    public function label(): string
    {
        return self::strHeadline($this->name);
    }

    protected static function strHeadline(string $value): string
    {
        return (new UnicodeString($value))->trim();
    }


    public static function list(): array
    {
        $formattedValues = [];
        foreach (self::cases() as $case) {
            $formattedValues[$case->value] = $case->label();
        }

        uksort($formattedValues, function ($a, $b) {
            return strcasecmp($a, $b);
        });

        return $formattedValues;
    }
}
