<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

class DocumentApprovalsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('document_approvals');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Documents', ['foreignKey' => 'document_id']);
        $this->belongsTo('Users', ['foreignKey' => 'approver_id']);
    }
}
