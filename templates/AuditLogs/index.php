<?php $this->assign('title', 'Audit Logs — DocFlow'); ?>

<div class="space-y-6">
    <div class="animate-fade-up">
        <h1 style="font-family: 'Syne'; font-size: 1.75rem; font-weight: 800; color: white;">🛡️ Audit Logs</h1>
        <p style="color: #4a5568; font-size: 0.85rem; margin-top: 4px;">Riwayat semua aktivitas sistem</p>
    </div>

    <!-- Filter -->
    <div class="glass rounded-2xl p-4 animate-fade-up delay-1">
        <form method="get" action="/audit-logs">
            <div class="flex flex-col sm:flex-row gap-3">
                <select name="action" class="input-field" style="max-width: 200px; padding: 10px 14px;">
                    <option value="">Semua Aksi</option>
                    <?php foreach (['login','logout','create','update','delete','submit','approved','rejected','download'] as $action): ?>
                    <option value="<?= $action ?>" <?= ($actionFilter ?? '') === $action ? 'selected' : '' ?>><?= ucfirst($action) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Filter</button>
                <?php if ($actionFilter): ?>
                <a href="/audit-logs" class="btn btn-ghost" style="padding: 10px 16px;">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="glass rounded-2xl overflow-hidden animate-fade-up delay-2">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th class="hidden sm:table-cell">Entity</th>
                        <th class="hidden md:table-cell">Deskripsi</th>
                        <th class="hidden lg:table-cell">IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td>
                            <span style="font-size: 0.7rem; color: #374151; font-family: 'JetBrains Mono';">
                                <?= $log->created->format('d M Y') ?><br>
                                <span style="color: #4a5568;"><?= $log->created->format('H:i:s') ?></span>
                            </span>
                        </td>
                        <td>
                            <div style="font-size: 0.82rem; color: #94a3b8;"><?= h($log->user->name ?? 'System') ?></div>
                        </td>
                        <td>
                            <?php
                            $actionColors = [
                                'login' => '#34d399', 'logout' => '#94a3b8',
                                'create' => '#00f5ff', 'update' => '#fbbf24',
                                'delete' => '#f87171', 'submit' => '#a78bfa',
                                'approved' => '#34d399', 'rejected' => '#f87171',
                                'download' => '#60a5fa',
                            ];
                            $color = $actionColors[$log->action] ?? '#94a3b8';
                            ?>
                            <span style="font-family: 'JetBrains Mono'; font-size: 0.72rem; font-weight: 600; color: <?= $color ?>; padding: 3px 8px; background: <?= $color ?>18; border: 1px solid <?= $color ?>30; border-radius: 6px;">
                                <?= strtoupper($log->action) ?>
                            </span>
                        </td>
                        <td class="hidden sm:table-cell">
                            <span style="font-size: 0.75rem; color: #64748b;"><?= h($log->entity) ?> #<?= h($log->entity_id ?? '-') ?></span>
                        </td>
                        <td class="hidden md:table-cell">
                            <span style="font-size: 0.78rem; color: #64748b;"><?= h(substr($log->description ?? '', 0, 60)) ?></span>
                        </td>
                        <td class="hidden lg:table-cell">
                            <span style="font-size: 0.7rem; color: #374151; font-family: 'JetBrains Mono';"><?= h($log->ip_address ?? '—') ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (count($logs->toArray()) === 0): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 32px; color: #374151;">Belum ada log</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Simple pagination -->
        <?php
        $totalPages = isset($total, $limit) ? (int) ceil($total / $limit) : 1;
        $currentPage = $page ?? 1;
        if ($totalPages > 1):
        ?>
        <div class="p-4 border-t border-white/5 flex justify-end gap-2">
            <?php if ($currentPage > 1): ?>
            <a href="?page=<?= $currentPage - 1 ?>&action=<?= h($actionFilter ?? '') ?>" class="btn btn-ghost" style="padding: 6px 12px; font-size: 0.75rem;">← Prev</a>
            <?php endif; ?>
            <span style="font-size: 0.75rem; color: #374151; font-family: 'JetBrains Mono'; padding: 6px 10px;">
                <?= $currentPage ?>/<?= $totalPages ?>
            </span>
            <?php if ($currentPage < $totalPages): ?>
            <a href="?page=<?= $currentPage + 1 ?>&action=<?= h($actionFilter ?? '') ?>" class="btn btn-ghost" style="padding: 6px 12px; font-size: 0.75rem;">Next →</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<script>lucide.createIcons();</script>
