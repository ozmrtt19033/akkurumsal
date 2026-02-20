<?php

return [
    'api_url' => env('ETKIN_API_URL', 'http://www.birikimpromosyon.com/api/json/'),
    'hash' => env('ETKIN_API_HASH'),
    'email' => env('ETKIN_API_EMAIL'),
    'user_agent' => env('ETKIN_USER_AGENT', 'akkurumsal.com'),
    'timeout' => (int) env('ETKIN_API_TIMEOUT', 60),
];
