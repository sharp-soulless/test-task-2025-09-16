<?php

return [
    'POST' => [
        'api/import' => [
            'controller' => \App\Controllers\ProductController::class,
            'method' => 'import'
        ],
    ],
    'GET' => [
        //
    ],
];