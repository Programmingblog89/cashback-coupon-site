<?php
// config/app.php

return [
    'app_name' => 'CashbackHub',
    'app_version' => '1.0.0',
    'environment' => 'development', // production, development
    'debug' => true,
    
    'session' => [
        'lifetime' => 120, // minutes
        'secure' => false, // true for HTTPS only
        'httponly' => true,
    ],
    
    'upload' => [
        'max_size' => 5242880, // 5MB in bytes
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],
        'path' => BASE_PATH . '/public/uploads/',
    ],
    
    'pagination' => [
        'per_page' => 20,
        'admin_per_page' => 15,
    ],
    
    'mail' => [
        'from_email' => 'noreply@cashbackhub.com',
        'from_name' => 'CashbackHub',
    ],
    
    'cashback' => [
        'user_percentage' => 50, // 50% of commission goes to user
        'admin_percentage' => 50, // 50% retained by admin
        'minimum_withdrawal' => 500, // Minimum Rs. 500 for withdrawal
        'withdrawal_methods' => ['bank_transfer', 'upi', 'paytm', 'paypal'],
    ],
    
    'referral' => [
        'bonus' => 100, // Rs. 100 bonus for each referral
        'commission_percentage' => 10, // 10% of referred user's cashback
    ],
    
    'affiliate' => [
        'networks' => [
            'amazon' => [
                'name' => 'Amazon Associates',
                'api_key' => '',
                'api_secret' => '',
                'tracking_id' => '',
            ],
            'flipkart' => [
                'name' => 'Flipkart Affiliate',
                'api_key' => '',
                'api_secret' => '',
                'tracking_id' => '',
            ],
            'commission_junction' => [
                'name' => 'CJ Affiliate',
                'api_key' => '',
            ],
            'admitad' => [
                'name' => 'Admitad',
                'api_key' => '',
            ],
        ],
    ],
    
    'categories' => [
        'Fashion & Apparel',
        'Electronics & Gadgets',
        'Home & Kitchen',
        'Beauty & Personal Care',
        'Books & Education',
        'Travel & Hotels',
        'Food & Restaurants',
        'Health & Fitness',
        'Web Hosting & Domains',
        'Online Courses',
        'Software & Tools',
        'Grocery & Essentials',
        'Sports & Outdoors',
        'Toys & Kids',
        'Jewelry & Accessories',
    ],
];
