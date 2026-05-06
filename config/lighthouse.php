<?php

use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Nuwave\Lighthouse\Http\Middleware\AttemptAuthentication;

return [
    'route' => [
        'uri' => '/graphql',
        'middleware' => [
            EnsureFrontendRequestsAreStateful::class,
            AttemptAuthentication::class,
        ],
    ],

    'guards' => ['sanctum'],
];
