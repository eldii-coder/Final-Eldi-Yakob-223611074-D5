<?php
return [
    'db' => [
        'dsn' => 'mysql:host=128.0.0.1;dbname=apiphp;charset=utf8mb4',
        'user' => 'root',
        'pass' => ''
    ],
    'app' => [
        'env' => 'local',
        'base_url' => 'http://localhost/api-php-native-eldi/public',
        'jwt_secret' => 'laboratorium_informatika_eldi_yap>=32_chars',
        'allowed_origins' => ['http://localhost:3000', 'http://localhost']
    ]
];
