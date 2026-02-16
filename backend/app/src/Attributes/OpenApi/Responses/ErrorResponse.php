<?php

namespace App\Attributes\OpenApi\Responses;

use OpenApi\Attributes\JsonContent;
use OpenApi\Attributes\Property;
use OpenApi\Attributes\Response;

#[\Attribute(
    \Attribute::TARGET_CLASS
    | \Attribute::TARGET_METHOD
    | \Attribute::IS_REPEATABLE
)]
final class ErrorResponse extends Response
{
    public function __construct(int $status = 400, string $description = 'Error')
    {
        parent::__construct(
            response: $status,
            description: $description,
            content: new JsonContent(
                properties: [
                    new Property(
                        property: 'error',
                        properties: [
                            new Property(property: 'params', type: 'object', example: (object)['carrier' => 'unknown']),
                            new Property(property: 'message', type: 'string', example: $description),
                        ],
                        type: 'object'
                    ),
                ],
                type: 'object'
            )
        );
    }
}
