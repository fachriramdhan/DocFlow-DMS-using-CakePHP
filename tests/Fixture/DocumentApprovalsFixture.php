<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DocumentApprovalsFixture
 */
class DocumentApprovalsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'document_id' => 1,
                'approver_id' => 1,
                'sequence' => 1,
                'level' => 'Lorem ipsum dolor ',
                'status' => 'Lorem ipsum dolor ',
                'notes' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'acted_at' => '2026-02-23 10:09:46',
                'created' => '2026-02-23 10:09:46',
                'modified' => '2026-02-23 10:09:46',
            ],
        ];
        parent::init();
    }
}
