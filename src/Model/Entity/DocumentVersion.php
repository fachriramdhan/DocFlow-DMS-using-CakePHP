<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DocumentVersion Entity
 *
 * @property int $id
 * @property int $document_id
 * @property string $version
 * @property string $file_path
 * @property string $file_name
 * @property int|null $file_size
 * @property string|null $file_type
 * @property string $checksum
 * @property string|null $changelog
 * @property int $uploaded_by
 * @property \Cake\I18n\DateTime $created
 *
 * @property \App\Model\Entity\Document $document
 */
class DocumentVersion extends Entity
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
        'version' => true,
        'file_path' => true,
        'file_name' => true,
        'file_size' => true,
        'file_type' => true,
        'checksum' => true,
        'changelog' => true,
        'uploaded_by' => true,
        'created' => true,
        'document' => true,
    ];
}
