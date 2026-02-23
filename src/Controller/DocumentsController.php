<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\ApprovalService;
use App\Service\AuditService;
use App\Service\DocumentUploadService;
use Cake\Http\Response;

class DocumentsController extends AppController
{
    private AuditService $audit;

    public function initialize(): void
    {
        parent::initialize();
        $this->audit = new AuditService();
    }

    public function index(): void
    {
        $role = $this->Authentication->getIdentity()->role;
        $userId = $this->currentUserId();

        $query = $this->fetchTable('Documents')->find()
            ->contain(['Users'])
            ->orderBy(['Documents.created' => 'DESC']);

        if ($role === 'owner') {
            $query->where(['Documents.owner_id' => $userId]);
        } elseif ($role === 'viewer') {
            $query->where(['Documents.status' => 'published']);
        }

        $search = $this->request->getQuery('search');
        if ($search) {
            $query->where(['OR' => [
                ['Documents.title LIKE' => "%{$search}%"],
                ['Documents.doc_number LIKE' => "%{$search}%"],
                ['Documents.category LIKE' => "%{$search}%"],
            ]]);
        }

        $statusFilter = $this->request->getQuery('status');
        if ($statusFilter) {
            $query->where(['Documents.status' => $statusFilter]);
        }

        // Manual pagination tanpa PaginatorComponent
        $page = (int) ($this->request->getQuery('page') ?? 1);
        $limit = 15;
        $total = $query->count();
        $documents = $query->limit($limit)->offset(($page - 1) * $limit)->all();

        $this->set(compact('documents', 'search', 'statusFilter', 'page', 'limit', 'total'));
    }

    public function view(int $id): ?Response
    {
        $document = $this->fetchTable('Documents')->find()
            ->contain(['Users', 'DocumentVersions' => ['Users'], 'DocumentApprovals' => ['Users']])
            ->where(['Documents.id' => $id])
            ->firstOrFail();

        $role = $this->Authentication->getIdentity()->role;
        $userId = $this->currentUserId();

        if ($document->is_confidential && $role === 'viewer') {
            $this->Flash->error('🔒 Dokumen ini bersifat confidential.');
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('document', 'role', 'userId'));
        return null;
    }

    public function add(): ?Response
    {
        $redirect = $this->requireRole(['admin', 'owner']);
        if ($redirect) return $redirect;

        $documentsTable = $this->fetchTable('Documents');
        $document = $documentsTable->newEmptyEntity();

        if ($this->request->is('post')) {
            $uploadService = new DocumentUploadService();
            $uploadedFile = $this->request->getUploadedFile('file');

            $data = $this->request->getData();
            $data['owner_id'] = $this->currentUserId();
            $data['status'] = 'draft';
            $data['doc_number'] = 'DOC-' . strtoupper(uniqid());

            $document = $documentsTable->patchEntity($document, $data);

            if ($documentsTable->save($document)) {
                if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                    $errors = $uploadService->validateFile($uploadedFile);
                    if (empty($errors)) {
                        $meta = $uploadService->processUpload($uploadedFile);
                        $versionsTable = $this->fetchTable('DocumentVersions');
                        $version = $versionsTable->newEntity([
                            'document_id' => $document->id,
                            'version'     => '1.0',
                            'file_path'   => $meta->path,
                            'file_name'   => $meta->originalName,
                            'file_size'   => $meta->size,
                            'file_type'   => $meta->mimeType,
                            'checksum'    => $meta->checksum,
                            'changelog'   => 'Versi pertama',
                            'uploaded_by' => $this->currentUserId(),
                        ]);
                        $versionsTable->save($version);
                    }
                }

                $this->audit->log('create', 'Document', $document->id, "Dokumen baru: {$document->title}", $this->currentUserId(), $this->request);
                $this->Flash->success('🎉 Dokumen berhasil dibuat!');
                return $this->redirect(['action' => 'view', $document->id]);
            }
            $this->Flash->error('Gagal menyimpan dokumen.');
        }

        $this->set(compact('document'));
        return null;
    }

    public function edit(int $id): ?Response
    {
        $redirect = $this->requireRole(['admin', 'owner']);
        if ($redirect) return $redirect;

        $documentsTable = $this->fetchTable('Documents');
        $document = $documentsTable->get($id);

        if ($this->request->is(['post', 'put'])) {
            $document = $documentsTable->patchEntity($document, $this->request->getData());
            if ($documentsTable->save($document)) {
                $this->audit->log('update', 'Document', $id, "Edit: {$document->title}", $this->currentUserId(), $this->request);
                $this->Flash->success('✏️ Dokumen diperbarui!');
                return $this->redirect(['action' => 'view', $id]);
            }
        }

        $this->set(compact('document'));
        return null;
    }

    public function delete(int $id): Response
    {
        $redirect = $this->requireRole(['admin', 'owner']);
        if ($redirect) return $redirect;

        $this->request->allowMethod(['post', 'delete']);
        $document = $this->fetchTable('Documents')->get($id);

        if ($this->fetchTable('Documents')->delete($document)) {
            $this->audit->log('delete', 'Document', $id, "Hapus: {$document->title}", $this->currentUserId(), $this->request);
            $this->Flash->success('🗑️ Dokumen dihapus.');
        }
        return $this->redirect(['action' => 'index']);
    }

    public function submit(int $id): Response
    {
        $redirect = $this->requireRole(['admin', 'owner']);
        if ($redirect) return $redirect;

        $this->request->allowMethod(['post']);

        $reviewerId = (int) $this->request->getData('reviewer_id');
        $approverId = (int) $this->request->getData('approver_id');

        if (!$reviewerId || !$approverId) {
            $this->Flash->error('Pilih Reviewer dan Approver dulu!');
            return $this->redirect(['action' => 'view', $id]);
        }

        $approvalService = new ApprovalService();
        if ($approvalService->submitForReview($id, $reviewerId, $approverId)) {
            $this->audit->log('submit', 'Document', $id, 'Submit untuk review', $this->currentUserId(), $this->request);
            $this->Flash->success('📤 Dokumen berhasil disubmit untuk review!');
        } else {
            $this->Flash->error('Gagal submit dokumen.');
        }

        return $this->redirect(['action' => 'view', $id]);
    }

    public function download(int $id): ?Response
    {
        $document = $this->fetchTable('Documents')->find()
            ->contain(['DocumentVersions'])
            ->where(['Documents.id' => $id])
            ->firstOrFail();

        $versions = $document->document_versions;
        $latestVersion = !empty($versions) ? end($versions) : null;

        if (!$latestVersion || !file_exists($latestVersion->file_path)) {
            $this->Flash->error('File tidak ditemukan.');
            return $this->redirect(['action' => 'view', $id]);
        }

        $this->audit->log('download', 'Document', $id, "Download: {$document->title}", $this->currentUserId(), $this->request);

        return $this->response->withFile($latestVersion->file_path, [
            'download' => true,
            'name'     => $latestVersion->file_name,
        ]);
    }
}
