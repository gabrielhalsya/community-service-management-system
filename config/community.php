<?php

return [
    // Keep this key stable across deployments. It is separate from APP_KEY so
    // routine encryption-key rotation does not invalidate indexed NIK hashes.
    'nik_hash_key' => env('NIK_HASH_KEY'),
    'kk_hash_key' => env('KK_HASH_KEY'),
    'location' => [
        'village' => env('COMMUNITY_VILLAGE_NAME'),
        'district' => env('COMMUNITY_DISTRICT_NAME'),
        'regency' => env('COMMUNITY_REGENCY_NAME'),
        'province' => env('COMMUNITY_PROVINCE_NAME'),
    ],
    'bootstrap_admin' => [
        'name' => env('BOOTSTRAP_ADMIN_NAME'),
        'email' => env('BOOTSTRAP_ADMIN_EMAIL'),
        'password' => env('BOOTSTRAP_ADMIN_PASSWORD'),
    ],
];
