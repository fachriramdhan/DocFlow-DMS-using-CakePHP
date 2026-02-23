<?php
declare(strict_types=1);

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return static function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {

        // Default
        $builder->connect('/', ['controller' => 'Dashboard', 'action' => 'index']);

        // Auth
        $builder->connect('/login',   ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/logout',  ['controller' => 'Users', 'action' => 'logout']);
        $builder->connect('/profile', ['controller' => 'Users', 'action' => 'profile']);

        // Dashboard
        $builder->connect('/dashboard', ['controller' => 'Dashboard', 'action' => 'index']);

        // Documents
        $builder->connect('/documents',
            ['controller' => 'Documents', 'action' => 'index']);
        $builder->connect('/documents/add',
            ['controller' => 'Documents', 'action' => 'add']);
        $builder->connect('/documents/{id}',
            ['controller' => 'Documents', 'action' => 'view'],
            ['pass' => ['id'], 'id' => '[0-9]+']);
        $builder->connect('/documents/{id}/edit',
            ['controller' => 'Documents', 'action' => 'edit'],
            ['pass' => ['id'], 'id' => '[0-9]+']);
        $builder->connect('/documents/{id}/delete',
            ['controller' => 'Documents', 'action' => 'delete'],
            ['pass' => ['id'], 'id' => '[0-9]+']);
        $builder->connect('/documents/{id}/submit',
            ['controller' => 'Documents', 'action' => 'submit'],
            ['pass' => ['id'], 'id' => '[0-9]+']);
        $builder->connect('/documents/{id}/download',
            ['controller' => 'Documents', 'action' => 'download'],
            ['pass' => ['id'], 'id' => '[0-9]+']);

        // Approvals
        $builder->connect('/approvals/queue',
            ['controller' => 'DocumentApprovals', 'action' => 'myQueue']);
        $builder->connect('/approvals/action/{id}',
            ['controller' => 'DocumentApprovals', 'action' => 'action'],
            ['pass' => ['id'], 'id' => '[0-9]+']);

        // Users (admin) - urutan penting! /add harus sebelum /{id}
        $builder->connect('/users',
            ['controller' => 'Users', 'action' => 'index']);
        $builder->connect('/users/add',
            ['controller' => 'Users', 'action' => 'add']);
        $builder->connect('/users/{id}/edit',
            ['controller' => 'Users', 'action' => 'edit'],
            ['pass' => ['id'], 'id' => '[0-9]+']);
        $builder->connect('/users/{id}/delete',
            ['controller' => 'Users', 'action' => 'delete'],
            ['pass' => ['id'], 'id' => '[0-9]+']);

        // Audit logs
        $builder->connect('/audit-logs',
            ['controller' => 'AuditLogs', 'action' => 'index']);

        // TANPA fallbacks - supaya tidak ada route liar
    });
};
