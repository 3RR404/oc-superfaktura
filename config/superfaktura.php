<?php

return [
    'app' => [
        'base_uri' => env('SUPERFAKTURA_API_BASE_URI', 'https://sandbox.superfaktura.sk'),
        'enviroment' => env('SUPERFAKTURA_ENVIRONMENT', 'local'), // local or dev use sandbox
    ],
];
