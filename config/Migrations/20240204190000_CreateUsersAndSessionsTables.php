<?php

use Migrations\AbstractMigration;

class CreateUsersAndSessionsTables extends AbstractMigration
{
    public function change(): void
    {
        $usersTable = $this->table('users');
        $usersTable
            ->addColumn('name', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('phone', 'string', ['limit' => 15, 'null' => true])
            ->addColumn('email', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('password', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('address', 'text', ['null' => true])
            ->addColumn('role', 'enum', ['values' => ['Admin', 'User'], 'default' => 'User', 'null' => false])
            ->addColumn('status', 'boolean', ['default' => true])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('modified', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
            ->addIndex(['email'], ['unique' => true])
            ->create();

        $sessionsTable = $this->table('sessions');
        $sessionsTable
            ->addColumn('user_id', 'integer', ['null' => true])
            ->addColumn('session_id', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('ip_address', 'string', ['limit' => 50, 'null' => true])
            ->addColumn('browser', 'string', ['limit' => 100, 'null' => true])
            ->addColumn('os', 'string', ['limit' => 100, 'null' => true])
            ->addColumn('device', 'string', ['limit' => 50, 'null' => true])
            ->addColumn('login_time', 'datetime', ['null' => true])
            ->addColumn('logout_time', 'datetime', ['null' => true])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE'])
            ->create();
    }
}