<?php
declare(strict_types=1);

namespace App\Controller;

class AuditLogsController extends AppController
{
    public function index(): void
    {
        $redirect = $this->requireRole(['admin']);
        if ($redirect) return;

        $query = $this->fetchTable('AuditLogs')->find()
            ->contain(['Users'])
            ->orderBy(['AuditLogs.created' => 'DESC']);

        $actionFilter = $this->request->getQuery('action');
        if ($actionFilter) {
            $query->where(['AuditLogs.action' => $actionFilter]);
        }

        $page  = (int) ($this->request->getQuery('page') ?? 1);
        $limit = 30;
        $total = $query->count();
        $logs  = $query->limit($limit)->offset(($page - 1) * $limit)->all();

        $this->set(compact('logs', 'actionFilter', 'page', 'limit', 'total'));
    }
}
