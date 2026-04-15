<?php
return  [
    'default' => getenv('DB_CONNECTION') ?: 'pgsql',
    'connections' => [
        'pgsql' => [
            'driver'      => 'pgsql',
            'host'        => getenv('DB_HOST') ?: '127.0.0.1',
            'port'        => getenv('DB_PORT') ?: '5432',
            'database'    => getenv('DB_DATABASE') ?: 'hufu',
            'username'    => getenv('DB_USERNAME') ?: 'hufu_user',
            'password'    => getenv('DB_PASSWORD') ?: 'hufu_pass',
            'charset'     => 'utf8',
            'prefix'      => '',
            'schema'      => 'public',
            'pool' => [
                'max_connections' => 10,
                'min_connections' => 1,
                'wait_timeout' => 3,
                'idle_timeout' => 60,
                'heartbeat_interval' => 50,
            ],
        ],
    ],
];