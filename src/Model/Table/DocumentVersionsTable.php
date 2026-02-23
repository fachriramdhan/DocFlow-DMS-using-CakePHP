<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

class DocumentVersionsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('document_versions');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp', ['events' => ['Model.beforeSave' => ['created' => 'new']]]);

        $this->belongsTo('Documents', ['foreignKey' => 'document_id']);
        $this->belongsTo('Users', ['foreignKey' => 'uploaded_by']);
    }
}
