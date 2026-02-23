<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateDocumentsTable extends BaseMigration
{
    public function change(): void
    {
        $table = $this->table('documents');
        $table
            ->addColumn('title', 'string', ['limit' => 255])
            ->addColumn('doc_number', 'string', ['limit' => 50])
            ->addColumn('category', 'string', ['limit' => 100])
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('status', 'string', ['limit' => 20, 'default' => 'draft'])
            ->addColumn('owner_id', 'integer')
            ->addColumn('current_version', 'string', ['limit' => 10, 'default' => '1.0'])
            ->addColumn('tags', 'text', ['null' => true])
            ->addColumn('is_confidential', 'boolean', ['default' => false])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('modified', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->create();
    }
}
