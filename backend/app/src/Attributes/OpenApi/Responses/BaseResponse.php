<?php

namespace App\Attributes\OpenApi\Responses;

use OpenApi\Attributes\Items;
use OpenApi\Attributes\JsonContent;
use OpenApi\Attributes\Response;

#[\Attribute(
    \Attribute::TARGET_CLASS
    | \Attribute::TARGET_METHOD
    | \Attribute::IS_REPEATABLE
)]
final class BaseResponse extends Response
{
    public function __construct(
        string $resourceClass,
        int $response = 200,
        ?string $description = null,
        bool $many = false
    ) {
        $ref = '#/components/schemas/' . self::shortName($resourceClass);

        parent::__construct(
            response: $response,
            description: $description ?? 'Success Response',
            content: $many
                ? new JsonContent(type: 'array', items: new Items(ref: $ref))
                : new JsonContent(ref: $ref)
        );
    }

    private static function shortName(string $class): string
    {
        $parts = explode('\\', $class);
        return (string) end($parts);
    }
}
