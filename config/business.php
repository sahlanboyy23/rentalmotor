<?php

return [
    'profit_share' => [
        // Default business agreement: 70% owner, 30% admin.
        'owner_percentage' => env('OWNER_SHARE_PERCENTAGE', 70),
        'admin_percentage' => env('ADMIN_SHARE_PERCENTAGE', 30),
    ],
];
