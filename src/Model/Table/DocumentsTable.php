<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class DocumentsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('documents');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', ['foreignKey' => 'owner_id']);
        $this->hasMany('DocumentVersions', ['foreignKey' => 'document_id', 'dependent' => true]);
        $this->hasMany('DocumentApprovals', ['foreignKey' => 'document_id', 'dependent' => true]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('title', 'Judul dokumen harus diisi')
            ->notEmptyString('category', 'Kategori harus diisi')
            ->maxLength('title', 255, 'Judul terlalu panjang');

        return $validator;
    }
}
