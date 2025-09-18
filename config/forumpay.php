<?php

return [

    /*
    |
    |--------------------------------------------------------------------------
    | ForumPay configuration
    |--------------------------------------------------------------------------
    |
    | FORUMPAY_MODE: 'sandbox' or 'live' (defaults to sandbox)
    | FORUMPAY_API_KEY and FORUMPAY_SECRET_KEY left empty so you can fill them
    | on your server or via admin panel after deployment.
    |
    */

    'mode' => env('FORUMPAY_MODE', 'sandbox'),

    'api_key' => env('FORUMPAY_API_KEY', ''),

    'secret' => env('FORUMPAY_SECRET_KEY', ''),

    'base_uri' => env('FORUMPAY_BASE_URI', 'https://api.forumpay.com/pay/v2/'),

    // optional settings
    'pos_id' => env('FORUMPAY_POS_ID', 'WEB1'),
];