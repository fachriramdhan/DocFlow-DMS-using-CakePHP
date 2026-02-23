<?php
declare(strict_types=1);

namespace App\Controller;

class DashboardController extends AppController
{
    public function index(): void
    {
        $userId = $this->currentUserId();
        $role = $this->Authentication->getIdentity()->role;

        $documentsTable = $this->fetchTable('Documents');
        $approvalsTable = $this->fetchTable('DocumentApprovals');
        $auditTable = $this->fetchTable('AuditLogs');

        $stats = [
            'total'        => $documentsTable->find()->count(),
            'draft'        => $documentsTable->find()->where(['status' => 'draft'])->count(),
            'under_review' => $documentsTable->find()->where(['status' => 'under_review'])->count(),
            'published'    => $documentsTable->find()->where(['status' => 'published'])->count(),
            'rejected'     => $documentsTable->find()->where(['status' => 'rejected'])->count(),
        ];

        $recentDocs = $documentsTable->find()
            ->contain(['Users'])
            ->orderBy(['Documents.created' => 'DESC'])
            ->limit(5)
            ->all();

        $myPendingApprovals = [];
        if (in_array($role, ['reviewer', 'approver', 'admin'])) {
            $myPendingApprovals = $approvalsTable->find()
                ->contain(['Documents'])
                ->where(['DocumentApprovals.approver_id' => $userId, 'DocumentApprovals.status' => 'pending'])
                ->all();
        }

        $myDocuments = [];
        if (in_array($role, ['owner', 'admin'])) {
            $myDocuments = $documentsTable->find()
                ->where(['owner_id' => $userId])
                ->orderBy(['created' => 'DESC'])
                ->limit(5)
                ->all();
        }

        $recentActivity = $auditTable->find()
            ->contain(['Users'])
            ->orderBy(['AuditLogs.created' => 'DESC'])
            ->limit(10)
            ->all();

        $this->set(compact('stats', 'recentDocs', 'myPendingApprovals', 'myDocuments', 'recentActivity', 'role'));
    }
}
