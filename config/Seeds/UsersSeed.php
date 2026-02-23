<?php
declare(strict_types=1);

use Migrations\BaseSeed;

class UsersSeed extends BaseSeed
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Sistem',
                'email' => 'admin@dms.local',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'department' => 'IT',
                'is_active' => 1,
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'owner@dms.local',
                'password' => password_hash('owner123', PASSWORD_DEFAULT),
                'role' => 'owner',
                'department' => 'Operations',
                'is_active' => 1,
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Siti Reviewer',
                'email' => 'reviewer@dms.local',
                'password' => password_hash('reviewer123', PASSWORD_DEFAULT),
                'role' => 'reviewer',
                'department' => 'Quality',
                'is_active' => 1,
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Andi Approver',
                'email' => 'approver@dms.local',
                'password' => password_hash('approver123', PASSWORD_DEFAULT),
                'role' => 'approver',
                'department' => 'Management',
                'is_active' => 1,
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Viewer Test',
                'email' => 'viewer@dms.local',
                'password' => password_hash('viewer123', PASSWORD_DEFAULT),
                'role' => 'viewer',
                'department' => 'General',
                'is_active' => 1,
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->table('users')->insert($users)->saveData();
    }
}