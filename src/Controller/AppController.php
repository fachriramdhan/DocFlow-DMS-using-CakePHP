<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Response;

class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');

        // Hanya load Authentication jika bukan ErrorController
        if (!($this instanceof \Cake\Controller\ErrorController)) {
            $this->loadComponent('Authentication.Authentication');
        }
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        if ($this->components()->has('Authentication')) {
            $this->Authentication->addUnauthenticatedActions(['login', 'logout']);
        }
    }

    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        if ($this->components()->has('Authentication')) {
            $identity = $this->Authentication->getIdentity();
            $this->set('currentUser', $identity ? $identity->getOriginalData() : null);
            $this->set('currentRole', $identity ? $identity->role : null);
        } else {
            $this->set('currentUser', null);
            $this->set('currentRole', null);
        }
    }

    protected function requireRole(array $roles): ?Response
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity || !in_array($identity->role, $roles)) {
            $this->Flash->error('⛔ Akses ditolak. Kamu nggak punya izin untuk ini.');
            return $this->redirect($this->referer() ?: ['controller' => 'Dashboard', 'action' => 'index']);
        }
        return null;
    }

    protected function currentUserId(): ?int
    {
        return $this->Authentication->getIdentity()?->id;
    }
}
