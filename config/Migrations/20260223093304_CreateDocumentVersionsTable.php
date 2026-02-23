<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateDocumentVersionsTable extends BaseMigration
{
    public function change(): void
    {
        $table = $this->table('document_versions');
        $table
            ->addColumn('document_id', 'integer')
            ->addColumn('version', 'string', ['limit' => 10])
            ->addColumn('file_path', 'string', ['limit' => 500])
            ->addColumn('file_name', 'string', ['limit' => 255])
            ->addColumn('file_size', 'integer', ['null' => true])
            ->addColumn('file_type', 'string', ['limit' => 50, 'null' => true])
            ->addColumn('checksum', 'string', ['limit' => 64])
            ->addColumn('changelog', 'text', ['null' => true])
            ->addColumn('uploaded_by', 'integer')
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->create();
    }
}
