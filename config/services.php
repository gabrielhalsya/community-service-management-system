<?php

return [
    'rust_analytics' => [
        'url' => env('RUST_ANALYTICS_URL', 'http://127.0.0.1:8090'),
        'token' => env('RUST_ANALYTICS_TOKEN'),
        'timeout' => (float) env('RUST_ANALYTICS_TIMEOUT', 2),
    ],
];
