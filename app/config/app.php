<?php
/**
 * Global application configuration.
 * Copy this file's values into your local environment before deploying.
 */
return [
    'app_name'   => 'Meetel ERP',
    'env'        => 'local', // local | production
    // Base URL of the app. On XAMPP this is usually http://localhost/meetel-erp
    'base_url'   => 'http://localhost/meetel-erp',
    'timezone'   => 'Asia/Kolkata',

    // Maps: Leaflet.js + OpenStreetMap tiles — free, no API key or signup required.
    // GPS check-in/out uses the browser's built-in Geolocation API (also free, no key needed).
    'map_tile_url' => 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    'map_attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',

    // Business rules
    'follow_up_buffer_days'   => 5,   // subtract from avg order cycle
    'default_order_cycle_days' => 30, // used until a customer has order history
    'no_order_threshold_days' => 120, // customer moves to NOT ORDERING after this

    // Uploads
    'upload_path' => __DIR__ . '/../../public/uploads',
    'upload_url'  => '/public/uploads',
    'max_upload_size' => 5 * 1024 * 1024, // 5MB
];
