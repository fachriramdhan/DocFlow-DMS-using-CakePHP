<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Http\ServerRequest;
use Cake\ORM\TableRegistry;

class AuditService
{
    public function log(
        string $action,
        string $entity,
        ?int $entityId = null,
        ?string $description = null,
        ?int $userId = null,
        ?ServerRequest $request = null
    ): void {
        $auditTable = TableRegistry::getTableLocator()->get('AuditLogs');

        $log = $auditTable->newEntity([
            'user_id' => $userId,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'description' => $description,
            'ip_address' => $request?->clientIp(),
            'user_agent' => $request?->getHeaderLine('User-Agent'),
        ]);

        $auditTable->save($log);
    }
}
