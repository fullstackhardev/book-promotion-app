<?php

return [
    'currency' => 'INR',
    'admin' => [
        'email' => env('BOOK_PROMOTION_ADMIN_EMAIL'),
        'password' => env('BOOK_PROMOTION_ADMIN_PASSWORD'),
    ],
    'plans' => [
        'starter' => ['name' => 'Starter', 'amount' => 499],
        'featured' => ['name' => 'Featured', 'amount' => 999],
        'bestseller' => ['name' => 'Bestseller', 'amount' => 1999],
        'spotlight' => ['name' => 'Spotlight', 'amount' => 3999],
    ],
];
