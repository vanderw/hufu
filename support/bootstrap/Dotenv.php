<?php

namespace support\bootstrap;

use Webman\Bootstrap;
use Dotenv\Dotenv as PhpDotenv;

class Dotenv implements Bootstrap
{
    public static function start($worker)
    {
        if (class_exists(PhpDotenv::class) && file_exists(base_path() . '/.env')) {
            PhpDotenv::createMutable(base_path())->load();
        }
    }
}
