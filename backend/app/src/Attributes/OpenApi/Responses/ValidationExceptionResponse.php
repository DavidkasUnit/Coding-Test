<?php

namespace App\Attributes\OpenApi\Responses;

use OpenApi\Attributes\Items;
use OpenApi\Attributes\JsonContent;
use OpenApi\Attributes\Property;
use OpenApi\Attributes\Response;

#[\Attribute(
    \Attribute::TARGET_CLASS
    | \Attribute::TARGET_METHOD
    | \Attribute::IS_REPEATABLE
)]
class ValidationExceptionResponse extends Response
{
    public function __construct()
    {
        parent::__construct(
            response: 422,
            description: 'Validation error',
            content: new JsonContent(
                properties: [
                    new Property(
                        property: 'error',
                        properties: [
                            new Property(property: 'key', type: 'string', example: 'shipping.validation_failed'),
                            new Property(property: 'params', type: 'object', example: (object)[]),
                            new Property(property: 'message', type: 'string', example: 'Validation failed'),
                            new Property(
                                property: 'fields',
                                type: 'array',
                                items: new Items(
                                    properties: [
                                        new Property(property: 'field', type: 'string', example: 'carrier'),
                                        new Property(property: 'message', type: 'string', example: 'This value should not be blank.'),
                                    ],
                                    type: 'object'
                                )
                            ),
                        ],
                        type: 'object'
                    ),
                ],
                type: 'object'
            )
        );
    }
}
