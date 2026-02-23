<?php
declare(strict_types=1);

namespace App\Service;

use App\Enum\DocumentStatus;
use Cake\ORM\TableRegistry;

class ApprovalService
{
    public function submitForReview(int $documentId, int $reviewerId, int $approverId): bool
    {
        $approvalsTable = TableRegistry::getTableLocator()->get('DocumentApprovals');
        $documentsTable = TableRegistry::getTableLocator()->get('Documents');

        $approvalsTable->deleteAll(['document_id' => $documentId]);

        $reviewApproval = $approvalsTable->newEntity([
            'document_id' => $documentId,
            'approver_id' => $reviewerId,
            'sequence' => 1,
            'level' => 'reviewer',
            'status' => 'pending',
        ]);

        $finalApproval = $approvalsTable->newEntity([
            'document_id' => $documentId,
            'approver_id' => $approverId,
            'sequence' => 2,
            'level' => 'approver',
            'status' => 'waiting',
        ]);

        if ($approvalsTable->save($reviewApproval) && $approvalsTable->save($finalApproval)) {
            $document = $documentsTable->get($documentId);
            $document->set('status', DocumentStatus::UnderReview->value);
            return (bool) $documentsTable->save($document);
        }

        return false;
    }

    public function processAction(int $approvalId, int $userId, string $action, string $notes = ''): array
    {
        $approvalsTable = TableRegistry::getTableLocator()->get('DocumentApprovals');
        $documentsTable = TableRegistry::getTableLocator()->get('Documents');

        $approval = $approvalsTable->get($approvalId);

        if ((int) $approval->get('approver_id') !== $userId) {
            return ['success' => false, 'message' => 'Kamu tidak punya akses untuk aksi ini.'];
        }

        if ($approval->get('status') !== 'pending') {
            return ['success' => false, 'message' => 'Approval ini sudah diproses.'];
        }

        $approval->set('status', $action);
        $approval->set('notes', $notes);
        $approval->set('acted_at', date('Y-m-d H:i:s'));
        $approvalsTable->save($approval);

        $documentId = (int) $approval->get('document_id');
        $document = $documentsTable->get($documentId);

        if ($action === 'rejected') {
            $document->set('status', DocumentStatus::Rejected->value);
            $documentsTable->save($document);
            return ['success' => true, 'message' => 'Dokumen ditolak.', 'new_status' => 'rejected'];
        }

        $nextApproval = $approvalsTable->find()
            ->where([
                'document_id' => $documentId,
                'sequence >' => (int) $approval->get('sequence'),
                'status' => 'waiting',
            ])
            ->first();

        if ($nextApproval) {
            $nextApproval->set('status', 'pending');
            $approvalsTable->save($nextApproval);
            $document->set('status', DocumentStatus::UnderApproval->value);
            $documentsTable->save($document);
            return ['success' => true, 'message' => 'Disetujui! Menunggu approval berikutnya.', 'new_status' => 'under_approval'];
        }

        $document->set('status', DocumentStatus::Published->value);
        $documentsTable->save($document);
        return ['success' => true, 'message' => '🎉 Dokumen berhasil dipublish!', 'new_status' => 'published'];
    }
}
