<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Document extends Entity
{
    protected array $_accessible = [
        'title' => true,
        'doc_number' => true,
        'category' => true,
        'description' => true,
        'status' => true,
        'owner_id' => true,
        'current_version' => true,
        'tags' => true,
        'is_confidential' => true,
    ];
}
