<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\ApprovalService;
use App\Service\AuditService;
use Cake\Http\Response;

class DocumentApprovalsController extends AppController
{
    public function action(int $id): Response
    {
        $redirect = $this->requireRole(['admin', 'reviewer', 'approver']);
        if ($redirect) return $redirect;

        $this->request->allowMethod(['post']);

        $action = $this->request->getData('action');
        $notes = $this->request->getData('notes', '');

        if (!in_array($action, ['approved', 'rejected'])) {
            $this->Flash->error('Aksi tidak valid.');
            return $this->redirect($this->referer() ?: ['controller' => 'Dashboard', 'action' => 'index']);
        }

        $approvalService = new ApprovalService();
        $result = $approvalService->processAction($id, $this->currentUserId(), $action, $notes);

        if ($result['success']) {
            $audit = new AuditService();
            $audit->log($action, 'DocumentApproval', $id, $result['message'], $this->currentUserId(), $this->request);
            $this->Flash->success($result['message']);
        } else {
            $this->Flash->error($result['message']);
        }

        return $this->redirect($this->referer() ?: ['controller' => 'Dashboard', 'action' => 'index']);
    }

    public function myQueue(): void
    {
        $redirect = $this->requireRole(['admin', 'reviewer', 'approver']);
        if ($redirect) return;

        $userId = $this->currentUserId();

        $pending = $this->fetchTable('DocumentApprovals')->find()
            ->contain(['Documents' => ['Users'], 'Users'])
            ->where(['DocumentApprovals.approver_id' => $userId, 'DocumentApprovals.status' => 'pending'])
            ->orderBy(['DocumentApprovals.created' => 'ASC'])
            ->all();

        $history = $this->fetchTable('DocumentApprovals')->find()
            ->contain(['Documents', 'Users'])
            ->where([
                'DocumentApprovals.approver_id' => $userId,
                'DocumentApprovals.status IN' => ['approved', 'rejected'],
            ])
            ->orderBy(['DocumentApprovals.acted_at' => 'DESC'])
            ->limit(20)
            ->all();

        $this->set(compact('pending', 'history'));
    }
}
