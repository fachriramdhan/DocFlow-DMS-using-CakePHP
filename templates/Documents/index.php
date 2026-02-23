<?php $this->assign('title', 'Dokumen — DocFlow'); ?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 animate-fade-up">
        <div>
            <h1 style="font-family: 'Syne', sans-serif; font-size: 1.75rem; font-weight: 800; color: white;">
                📂 Dokumen
            </h1>
            <p style="color: #4a5568; font-size: 0.85rem; margin-top: 4px;">Kelola semua dokumenmu di sini</p>
        </div>
        <?php if (in_array($currentRole, ['admin', 'owner'])): ?>
        <a href="/documents/add" class="btn btn-primary">
            <i data-lucide="plus" width="16" height="16"></i>
            Upload Dokumen
        </a>
        <?php endif; ?>
    </div>

    <!-- Filters -->
    <div class="glass rounded-2xl p-4 animate-fade-up delay-1">
        <form method="get" action="/documents">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input name="search" value="<?= h($search ?? '') ?>" placeholder="🔍 Cari judul, nomor, atau kategori..."
                        class="input-field" style="padding: 10px 14px;">
                </div>
                <select name="status" class="input-field" style="max-width: 180px; padding: 10px 14px;">
                    <option value="">Semua Status</option>
                    <option value="draft" <?= ($statusFilter ?? '') === 'draft' ? 'selected' : '' ?>>✏️ Draft</option>
                    <option value="under_review" <?= ($statusFilter ?? '') === 'under_review' ? 'selected' : '' ?>>🔍 Under Review</option>
                    <option value="under_approval" <?= ($statusFilter ?? '') === 'under_approval' ? 'selected' : '' ?>>⏳ Under Approval</option>
                    <option value="published" <?= ($statusFilter ?? '') === 'published' ? 'selected' : '' ?>>✅ Published</option>
                    <option value="rejected" <?= ($statusFilter ?? '') === 'rejected' ? 'selected' : '' ?>>❌ Rejected</option>
                </select>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Filter</button>
                <?php if ($search || $statusFilter): ?>
                <a href="/documents" class="btn btn-ghost" style="padding: 10px 16px;">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Documents table -->
    <div class="glass rounded-2xl overflow-hidden animate-fade-up delay-2">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Dokumen</th>
                        <th class="hidden sm:table-cell">Kategori</th>
                        <th>Status</th>
                        <th class="hidden md:table-cell">Owner</th>
                        <th class="hidden lg:table-cell">Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($documents as $doc): ?>
                    <tr>
                        <td>
                            <div style="color: white; font-weight: 600;">
                                <?= h(strlen($doc->title) > 45 ? substr($doc->title, 0, 45) . '…' : $doc->title) ?>
                                <?php if ($doc->is_confidential): ?>
                                <span style="font-size: 0.6rem; background: rgba(255,0,110,0.15); color: #ff006e; border: 1px solid rgba(255,0,110,0.2); padding: 2px 5px; border-radius: 4px; margin-left: 4px; font-family: 'JetBrains Mono';">🔒 CONFIDENTIAL</span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size: 0.7rem; color: #374151; font-family: 'JetBrains Mono'; margin-top: 2px;"><?= h($doc->doc_number) ?></div>
                        </td>
                        <td class="hidden sm:table-cell">
                            <span style="font-size: 0.8rem; color: #64748b;"><?= h($doc->category) ?></span>
                        </td>
                        <td>
                            <?php
                            $statusMap = [
                                'draft'          => ['badge-draft',    '✏️ Draft'],
                                'under_review'   => ['badge-review',   '🔍 Review'],
                                'under_approval' => ['badge-approval', '⏳ Approval'],
                                'published'      => ['badge-published','✅ Published'],
                                'rejected'       => ['badge-rejected', '❌ Rejected'],
                                'archived'       => ['badge-archived', '📦 Archived'],
                            ];
                            [$cls, $label] = $statusMap[$doc->status] ?? ['badge-draft', $doc->status];
                            ?>
                            <span class="badge <?= $cls ?>"><?= $label ?></span>
                        </td>
                        <td class="hidden md:table-cell">
                            <span style="font-size: 0.8rem; color: #64748b;"><?= h($doc->user->name ?? '-') ?></span>
                        </td>
                        <td class="hidden lg:table-cell">
                            <span style="font-size: 0.72rem; color: #374151; font-family: 'JetBrains Mono';">
                                <?= $doc->created->format('d M Y') ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <a href="/documents/<?= $doc->id ?>" class="btn btn-ghost" style="padding: 6px 10px;">
                                    <i data-lucide="eye" width="13" height="13"></i>
                                </a>
                                <?php if (in_array($currentRole, ['admin', 'owner']) && $doc->status === 'draft'): ?>
                                <a href="/documents/<?= $doc->id ?>/edit" class="btn btn-ghost" style="padding: 6px 10px;">
                                    <i data-lucide="edit" width="13" height="13"></i>
                                </a>
                                <?php endif; ?>
                                <?php if ($doc->status === 'published'): ?>
                                <a href="/documents/<?= $doc->id ?>/download" class="btn btn-ghost" style="padding: 6px 10px; color: #34d399; border-color: rgba(52,211,153,0.2);">
                                    <i data-lucide="download" width="13" height="13"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (count($documents->toArray()) === 0): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 48px; color: #374151;">
                            <div style="font-size: 2.5rem; margin-bottom: 12px;">📭</div>
                            <div style="font-weight: 600; color: #4a5568; margin-bottom: 4px;">Tidak ada dokumen</div>
                            <div style="font-size: 0.8rem;">Coba ubah filter atau upload dokumen baru</div>
                        </td>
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
        <div class="p-4 border-t border-white/5 flex items-center justify-between">
            <span style="font-size: 0.75rem; color: #374151; font-family: 'JetBrains Mono';">
                <?= $total ?? 0 ?> dokumen · halaman <?= $currentPage ?>/<?= $totalPages ?>
            </span>
            <div class="flex gap-2">
                <?php if ($currentPage > 1): ?>
                <a href="?page=<?= $currentPage - 1 ?>&search=<?= h($search ?? '') ?>&status=<?= h($statusFilter ?? '') ?>" class="btn btn-ghost" style="padding: 6px 12px; font-size: 0.75rem;">← Prev</a>
                <?php endif; ?>
                <?php if ($currentPage < $totalPages): ?>
                <a href="?page=<?= $currentPage + 1 ?>&search=<?= h($search ?? '') ?>&status=<?= h($statusFilter ?? '') ?>" class="btn btn-ghost" style="padding: 6px 12px; font-size: 0.75rem;">Next →</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>lucide.createIcons();</script>
