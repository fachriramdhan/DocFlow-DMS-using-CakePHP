<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\AuditService;
use Cake\Http\Response;

class UsersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->Authentication->addUnauthenticatedActions(['login', 'logout']);
    }

    public function login(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid()) {
            $user = $this->Authentication->getIdentity();

            $usersTable = $this->fetchTable('Users');
            $userEntity = $usersTable->get($user->id);
            $userEntity->last_login = date('Y-m-d H:i:s');
            $usersTable->save($userEntity);

            $audit = new AuditService();
            $audit->log('login', 'User', $user->id, "Login: {$user->email}", $user->id, $this->request);

            return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
        }

        if ($this->request->is('post') && $result && !$result->isValid()) {
            $this->Flash->error('😅 Email atau password salah, coba lagi!');
        }

        return null;
    }

    public function logout(): Response
    {
        $result = $this->Authentication->getResult();
        if ($result && $result->isValid()) {
            $user = $this->Authentication->getIdentity();
            $audit = new AuditService();
            $audit->log('logout', 'User', $user->id, "Logout: {$user->email}", $user->id, $this->request);
        }
        $this->Authentication->logout();
        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

    public function index(): void
    {
        $redirect = $this->requireRole(['admin']);
        if ($redirect) return;

        $page   = (int) ($this->request->getQuery('page') ?? 1);
        $limit  = 20;
        $query  = $this->fetchTable('Users')->find()->orderBy(['created' => 'DESC']);
        $total  = $query->count();
        $users  = $query->limit($limit)->offset(($page - 1) * $limit)->all();

        $this->set(compact('users', 'page', 'limit', 'total'));
    }

    public function add(): ?Response
    {
        $redirect = $this->requireRole(['admin']);
        if ($redirect) return $redirect;

        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->newEmptyEntity();

        if ($this->request->is('post')) {
            $user = $usersTable->patchEntity($user, $this->request->getData());
            if ($usersTable->save($user)) {
                $this->Flash->success('👤 User baru berhasil ditambahkan!');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Gagal menambah user.');
        }

        $this->set('user', $user);
        $this->set('roles', ['admin', 'owner', 'reviewer', 'approver', 'viewer']);
        return null;
    }

    public function edit(int $id): ?Response
    {
        $redirect = $this->requireRole(['admin']);
        if ($redirect) return $redirect;

        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->get($id);

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            if (empty($data['password'])) {
                unset($data['password']);
            }
            $user = $usersTable->patchEntity($user, $data);
            if ($usersTable->save($user)) {
                $this->Flash->success('✅ User updated!');
                return $this->redirect(['action' => 'index']);
            }
        }

        $this->set('user', $user);
        $this->set('roles', ['admin', 'owner', 'reviewer', 'approver', 'viewer']);
        return null;
    }

    public function delete(int $id): Response
    {
        $redirect = $this->requireRole(['admin']);
        if ($redirect) return $redirect;

        $this->request->allowMethod(['post', 'delete']);
        $user = $this->fetchTable('Users')->get($id);
        if ($this->fetchTable('Users')->delete($user)) {
            $this->Flash->success('🗑️ User dihapus.');
        }
        return $this->redirect(['action' => 'index']);
    }
}
