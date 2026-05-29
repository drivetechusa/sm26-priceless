<?php

return [
    'api_login_id' => env('AUTHORIZENET_API_LOGIN_ID'),
    'transaction_key' => env('AUTHORIZENET_TRANSACTION_KEY'),
    'sandbox' => env('AUTHORIZENET_SANDBOX', true),
    'public_client_key' => env('PUBLIC_CLIENT_KEY'),
    'sandbox_public_client_key' => env('SANDBOX_PUBLIC_CLIENT_KEY'),
    'sandbox_api_login_id' => env('AUTHORIZENET_SANDBOX_API_LOGIN_ID'),
    'sandbox_transaction_key' => env('AUTHORIZENET_SANDBOX_TRANSACTION_KEY')
];
