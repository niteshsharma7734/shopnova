<?php

return [
    'brand' => [
        'name' => 'SHOPNOVA',
        'tagline' => 'Everything You Love, All in One Place.',
        'email' => 'support@shopnova.in',
        'phone' => '+91 80 4567 8900',
        'gstin' => '29AABCS1429B1Z5',
        'address' => '42 Innovation Park, Indiranagar, Bengaluru, Karnataka 560038, India',
    ],

    'colors' => [
        'purple' => '#6C4CF1',
        'coral' => '#FF6B6B',
        'yellow' => '#FFBF47',
        'mint' => '#27C99A',
        'background' => '#F5F6FA',
        'dark' => '#202334',
        'white' => '#FFFFFF',
    ],

    'currency' => [
        'code' => env('SHOPNOVA_CURRENCY', 'INR'),
        'symbol' => env('SHOPNOVA_CURRENCY_SYMBOL', '₹'),
    ],

    'order_statuses' => [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'packed' => 'Packed',
        'shipped' => 'Shipped',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'return_requested' => 'Return Requested',
        'returned' => 'Returned',
        'refunded' => 'Refunded',
    ],

    'cod' => [
        'enabled' => true,
        'fee' => 49.00,
        'min_order' => 199.00,
        'max_order' => 25000.00,
    ],

    'pagination' => [
        'shop' => 12,
        'admin' => 15,
    ],
];
