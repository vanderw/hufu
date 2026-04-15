<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class InitHufuTables extends AbstractMigration
{
    public function change(): void
    {
        // settings
        $table1 = $this->table('settings');
        $table1->addColumn('key', 'string', ['limit' => 255])
              ->addColumn('value', 'text', ['null' => true])
              ->addColumn('description', 'string', ['limit' => 255, 'null' => true])
              ->addIndex(['key'], ['unique' => true])
              ->addTimestamps()
              ->create();

        // admin_users
        $table2 = $this->table('admin_users');
        $table2->addColumn('username', 'string', ['limit' => 128])
              ->addColumn('password', 'string', ['limit' => 255])
              ->addColumn('role', 'string', ['limit' => 64, 'null' => true])
              ->addColumn('status', 'integer', ['limit' => \Phinx\Db\Adapter\MysqlAdapter::INT_SMALL, 'default' => 1])
              ->addIndex(['username'], ['unique' => true])
              ->addTimestamps()
              ->create();

        // organizations
        $table3 = $this->table('organizations');
        $table3->addColumn('name', 'string', ['limit' => 255])
              ->addColumn('description', 'string', ['limit' => 500, 'null' => true])
              ->addColumn('status', 'integer', ['limit' => \Phinx\Db\Adapter\MysqlAdapter::INT_SMALL, 'default' => 1])
              ->addColumn('deleted_at', 'timestamp', ['null' => true])
              ->addTimestamps()
              ->create();

        // apps
        $table4 = $this->table('apps');
        $table4->addColumn('organization_id', 'integer')
              ->addColumn('name', 'string', ['limit' => 255])
              ->addColumn('app_secret', 'string', ['limit' => 255])
              ->addColumn('description', 'string', ['limit' => 500, 'null' => true])
              ->addColumn('status', 'integer', ['limit' => \Phinx\Db\Adapter\MysqlAdapter::INT_SMALL, 'default' => 1])
              ->addColumn('deleted_at', 'timestamp', ['null' => true])
              ->addForeignKey('organization_id', 'organizations', 'id', ['delete'=> 'CASCADE', 'update'=> 'CASCADE'])
              ->addTimestamps()
              ->create();

        // app_login_methods
        $table5 = $this->table('app_login_methods');
        $table5->addColumn('app_id', 'integer')
              ->addColumn('login_method_code', 'string', ['limit' => 64])
              ->addColumn('login_method_params', 'jsonb', ['null' => true])
              ->addColumn('is_enabled', 'boolean', ['default' => true])
              ->addIndex(['app_id', 'login_method_code'], ['unique' => true])
              ->addForeignKey('app_id', 'apps', 'id', ['delete'=> 'CASCADE', 'update'=> 'CASCADE'])
              ->addTimestamps()
              ->create();

        // users
        $table6 = $this->table('users');
        $table6->addColumn('organization_id', 'integer', ['null' => true])
              ->addColumn('app_id', 'integer', ['null' => true])
              ->addColumn('name', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('email', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('phone', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('password', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('avatar', 'string', ['limit' => 500, 'null' => true])
              ->addColumn('nickname', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('register_method_code', 'string', ['limit' => 64, 'null' => true])
              ->addColumn('status', 'integer', ['limit' => \Phinx\Db\Adapter\MysqlAdapter::INT_SMALL, 'default' => 1])
              ->addIndex(['email'])
              ->addIndex(['phone'])
              ->addForeignKey('organization_id', 'organizations', 'id', ['delete'=> 'SET_NULL', 'update'=> 'NO_ACTION'])
              ->addForeignKey('app_id', 'apps', 'id', ['delete'=> 'SET_NULL', 'update'=> 'NO_ACTION'])
              ->addTimestamps()
              ->create();

        // user_oauth_accounts
        $table7 = $this->table('user_oauth_accounts');
        $table7->addColumn('user_id', 'integer')
              ->addColumn('login_method_code', 'string', ['limit' => 64])
              ->addColumn('platform_account_id', 'string', ['limit' => 255])
              ->addColumn('access_token', 'text', ['null' => true])
              ->addColumn('raw_data', 'jsonb', ['null' => true])
              ->addIndex(['login_method_code', 'platform_account_id'], ['unique' => true])
              ->addForeignKey('user_id', 'users', 'id', ['delete'=> 'CASCADE', 'update'=> 'CASCADE'])
              ->addTimestamps()
              ->create();
    }
}
