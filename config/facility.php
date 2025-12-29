<?php

return [
    // Human-readable facility name
    'name' => env('FACILITY_NAME', 'Puskesmas Gomarmeti'),

    // Short brand prefix used with "SatuData"
    // Example: "Gomet" -> "GometSatuData"
    'brand_prefix' => env('FACILITY_BRAND_PREFIX', 'Gomet'),

    // Slug used in cache/localStorage keys, filenames, etc.
    'slug' => env('FACILITY_SLUG', 'gomet'),

    // Contact and header information for printable documents
    'header_title_1' => env('FACILITY_HEADER_TITLE_1', 'PUSKESMAS GOMARMETI'),
    'header_title_2' => env('FACILITY_HEADER_TITLE_2', ''),
    'address' => env('FACILITY_ADDRESS', ''),
    'email' => env('FACILITY_EMAIL', ''),
    'phone' => env('FACILITY_PHONE', ''),

    // Public logo path used in headers
    'logo_path' => env('FACILITY_LOGO_PATH', 'images/logo.png'),
];

