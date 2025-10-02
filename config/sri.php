<?php

return [
    // Prefix for the SRI/application number
    'prefix' => env('SRI_PREFIX', 'SRI-'),

    // Numeric range (inclusive) for the SRI number part
    'number_min' => (int) env('SRI_NUMBER_MIN', 1000),
    'number_max' => (int) env('SRI_NUMBER_MAX', 9999),
];
