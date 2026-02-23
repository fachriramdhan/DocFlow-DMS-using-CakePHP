<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateDocumentApprovalsTable extends BaseMigration
{
    public function change(): void
    {
        $table = $this->table('document_approvals');
        $table
            ->addColumn('document_id', 'integer')
            ->addColumn('approver_id', 'integer')
            ->addColumn('sequence', 'integer', ['default' => 1])
            ->addColumn('level', 'string', ['limit' => 20, 'default' => 'reviewer'])
            ->addColumn('status', 'string', ['limit' => 20, 'default' => 'pending'])
            ->addColumn('notes', 'text', ['null' => true])
            ->addColumn('acted_at', 'datetime', ['null' => true])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('modified', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->create();
    }
}
