<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class AdminUserSeed extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'username'    => 'admin',
                'password'    => password_hash('hufu123', PASSWORD_BCRYPT),
                'role'        => 'super_admin',
                'status'      => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]
        ];

        $posts = $this->table('admin_users');
        $posts->insert($data)
              ->saveData();
    }
}
