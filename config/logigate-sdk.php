<?php

return [
    'token' => env('LOGIGATE_API_TOKEN'),
    'base_url' => env('LOGIGATE_API_URL', 'https://api.honga.com/logigate/v1'),
    'timeout' => env('LOGIGATE_API_TIMEOUT', 30),
];
