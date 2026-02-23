<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class UsersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Documents', ['foreignKey' => 'owner_id']);
        $this->hasMany('DocumentApprovals', ['foreignKey' => 'approver_id']);
        $this->hasMany('AuditLogs', ['foreignKey' => 'user_id']);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('name', 'Nama harus diisi')
            ->email('email', false, 'Format email tidak valid')
            ->notEmptyString('email', 'Email harus diisi')
            ->minLength('password', 6, 'Password minimal 6 karakter')
            ->inList('role', ['admin', 'owner', 'reviewer', 'approver', 'viewer'], 'Role tidak valid');

        return $validator;
    }
}
