<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateAuditLogsTable extends BaseMigration
{
    public function change(): void
    {
        $table = $this->table('audit_logs');
        $table
            ->addColumn('user_id', 'integer', ['null' => true])
            ->addColumn('action', 'string', ['limit' => 100])
            ->addColumn('entity', 'string', ['limit' => 50])
            ->addColumn('entity_id', 'integer', ['null' => true])
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('ip_address', 'string', ['limit' => 45, 'null' => true])
            ->addColumn('user_agent', 'text', ['null' => true])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->create();
    }
}
