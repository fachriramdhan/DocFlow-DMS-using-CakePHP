<?php $this->assign('title', 'Manajemen User — DocFlow'); ?>

<div class="space-y-6">
    <div class="flex items-center justify-between animate-fade-up">
        <div>
            <h1 style="font-family: 'Syne'; font-size: 1.75rem; font-weight: 800; color: white;">👥 Manajemen User</h1>
            <p style="color: #4a5568; font-size: 0.85rem; margin-top: 4px;">Kelola semua user sistem</p>
        </div>
        <a href="/users/add" class="btn btn-primary">
            <i data-lucide="user-plus" width="16" height="16"></i>
            Tambah User
        </a>
    </div>

    <div class="glass rounded-2xl overflow-hidden animate-fade-up delay-1">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th class="hidden sm:table-cell">Department</th>
                        <th>Status</th>
                        <th class="hidden md:table-cell">Last Login</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #8b5cf6, #ec4899); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; color: white; flex-shrink: 0;">
                                    <?= strtoupper(substr($user->name, 0, 1)) ?>
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: white;"><?= h($user->name) ?></div>
                                    <div style="font-size: 0.72rem; color: #374151; font-family: 'JetBrains Mono';"><?= h($user->email) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge role-<?= h($user->role) ?>"><?= h($user->role) ?></span></td>
                        <td class="hidden sm:table-cell"><?= h($user->department ?? '—') ?></td>
                        <td>
                            <?php if ($user->is_active): ?>
                            <span class="badge badge-published">🟢 Active</span>
                            <?php else: ?>
                            <span class="badge badge-rejected">🔴 Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td class="hidden md:table-cell">
                            <span style="font-size: 0.72rem; color: #374151; font-family: 'JetBrains Mono';">
                                <?= $user->last_login ? $user->last_login->format('d M Y, H:i') : 'Belum pernah' ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <a href="/users/<?= $user->id ?>/edit" class="btn btn-ghost" style="padding: 6px 10px;">
                                    <i data-lucide="edit" width="13" height="13"></i>
                                </a>
                                <?php if ($user->id !== $currentUser->id): ?>
<form method="post" action="/users/<?= $user->id ?>/delete"

                                    <?= $this->Form->hidden('_csrfToken', ['value' => $this->request->getAttribute('csrfToken')]) ?>
                                    <button type="submit" class="btn btn-ghost" style="padding: 6px 10px; color: #f87171; border-color: rgba(248,113,113,0.2);"
                                            onclick="return confirm('Hapus user <?= h($user->name) ?>?')">
                                        <i data-lucide="trash-2" width="13" height="13"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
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
            <a href="?page=<?= $currentPage - 1 ?>" class="btn btn-ghost" style="padding: 6px 12px; font-size: 0.75rem;">← Prev</a>
            <?php endif; ?>
            <?php if ($currentPage < $totalPages): ?>
            <a href="?page=<?= $currentPage + 1 ?>" class="btn btn-ghost" style="padding: 6px 12px; font-size: 0.75rem;">Next →</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<script>lucide.createIcons();</script>
