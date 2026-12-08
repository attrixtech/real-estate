<?php

return [
    'base' => env('APP_CURRENCY_CODE') ?: env('APP_CURRENCY', 'USD'),
    'display' => env('DISPLAY_CURRENCY'),
    'stale_after_seconds' => 86400,
    'currencies' => [
        'INR' => ['minor_units' => 2, 'symbol' => '₹'],
        'USD' => ['minor_units' => 2, 'symbol' => '$'],
        'EUR' => ['minor_units' => 2, 'symbol' => '€'],
        'GBP' => ['minor_units' => 2, 'symbol' => '£'],
        'AED' => ['minor_units' => 2, 'symbol' => 'AED '],
        'AUD' => ['minor_units' => 2, 'symbol' => 'A$'],
        'CAD' => ['minor_units' => 2, 'symbol' => 'C$'],
        'JPY' => ['minor_units' => 0, 'symbol' => '¥'],
        'KWD' => ['minor_units' => 3, 'symbol' => 'د.ك'],
        'TJS' => ['minor_units' => 2, 'symbol' => 'ЅМ'],
    ],
];
