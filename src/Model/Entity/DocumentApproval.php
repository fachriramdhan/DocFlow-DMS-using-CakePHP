<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DocumentApproval Entity
 *
 * @property int $id
 * @property int $document_id
 * @property int $approver_id
 * @property int $sequence
 * @property string $level
 * @property string $status
 * @property string|null $notes
 * @property \Cake\I18n\DateTime|null $acted_at
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Document $document
 */
class DocumentApproval extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'document_id' => true,
        'approver_id' => true,
        'sequence' => true,
        'level' => true,
        'status' => true,
        'notes' => true,
        'acted_at' => true,
        'created' => true,
        'modified' => true,
        'document' => true,
    ];
}
