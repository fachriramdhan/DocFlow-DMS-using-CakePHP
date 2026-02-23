<?php $this->assign('title', 'Dashboard — DocFlow'); ?>

<div class="space-y-6">

    <!-- Page header -->
    <div class="animate-fade-up">
        <h1 style="font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; color: white; line-height: 1.1;">
            Halo, <?= h(explode(' ', $currentUser->name ?? 'User')[0]) ?> 👋
        </h1>
        <p style="color: #4a5568; margin-top: 4px; font-size: 0.9rem;">
            <?= date('l, d F Y') ?> — Dashboard Overview
        </p>
    </div>

    <!-- Stat cards -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 animate-fade-up delay-1">
        <?php
        $statCards = [
            ['label' => 'Total Dokumen', 'value' => $stats['total'], 'icon' => 'file-text', 'gradient' => 'from-cyan-400 to-blue-500', 'glow' => 'rgba(0,245,255,0.3)', 'bg' => 'rgba(0,245,255,0.05)'],
            ['label' => 'Draft', 'value' => $stats['draft'], 'icon' => 'edit-3', 'gradient' => 'from-slate-400 to-slate-600', 'glow' => 'rgba(100,116,139,0.3)', 'bg' => 'rgba(100,116,139,0.05)'],
            ['label' => 'In Review', 'value' => $stats['under_review'], 'icon' => 'search', 'gradient' => 'from-yellow-400 to-orange-500', 'glow' => 'rgba(251,191,36,0.3)', 'bg' => 'rgba(251,191,36,0.05)'],
            ['label' => 'Published', 'value' => $stats['published'], 'icon' => 'check-circle', 'gradient' => 'from-green-400 to-emerald-500', 'glow' => 'rgba(52,211,153,0.3)', 'bg' => 'rgba(52,211,153,0.05)'],
            ['label' => 'Rejected', 'value' => $stats['rejected'], 'icon' => 'x-circle', 'gradient' => 'from-red-400 to-pink-500', 'glow' => 'rgba(248,113,113,0.3)', 'bg' => 'rgba(248,113,113,0.05)'],
        ];
        foreach ($statCards as $card):
        ?>
        <div class="glass rounded-2xl p-5 relative overflow-hidden hover:border-white/10 transition-all duration-300"
             style="background: <?= $card['bg'] ?>; border: 1px solid rgba(255,255,255,0.05);">
            <div class="flex items-start justify-between">
                <div>
                    <div style="font-family: 'JetBrains Mono'; font-size: 0.65rem; color: #4a5568; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;"><?= $card['label'] ?></div>
                    <div style="font-family: 'Syne'; font-size: 2rem; font-weight: 800; color: white; line-height: 1;"><?= $card['value'] ?></div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br <?= $card['gradient'] ?> flex items-center justify-center flex-shrink-0" style="box-shadow: 0 4px 15px <?= $card['glow'] ?>;">
                    <i data-lucide="<?= $card['icon'] ?>" width="16" height="16" style="color: #050508;"></i>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Recent Documents -->
        <div class="lg:col-span-2 glass rounded-2xl overflow-hidden animate-fade-up delay-2">
            <div class="p-5 border-b border-white/5 flex items-center justify-between">
                <div>
                    <h3 style="font-weight: 700; color: white; font-size: 0.95rem;">📄 Dokumen Terbaru</h3>
                    <p style="font-size: 0.75rem; color: #4a5568; margin-top: 2px;">5 dokumen terakhir</p>
                </div>
                <a href="/documents" class="btn btn-ghost" style="padding: 6px 14px; font-size: 0.75rem;">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th class="hidden sm:table-cell">Kategori</th>
                            <th>Status</th>
                            <th class="hidden md:table-cell">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentDocs as $doc): ?>
                        <tr>
                            <td>
                                <a href="/documents/<?= $doc->id ?>" style="color: #e2e8f0; font-weight: 500; text-decoration: none; hover:color: #00f5ff;">
                                    <?= h(strlen($doc->title) > 40 ? substr($doc->title, 0, 40) . '...' : $doc->title) ?>
                                </a>
                                <div style="font-size: 0.7rem; color: #374151; font-family: 'JetBrains Mono'; margin-top: 2px;"><?= h($doc->doc_number) ?></div>
                            </td>
                            <td class="hidden sm:table-cell">
                                <span style="font-size: 0.8rem; color: #64748b;"><?= h($doc->category) ?></span>
                            </td>
                            <td>
                                <?php
                                $statusMap = [
                                    'draft' => ['badge-draft', '✏️', 'Draft'],
                                    'under_review' => ['badge-review', '🔍', 'Review'],
                                    'under_approval' => ['badge-approval', '⏳', 'Approval'],
                                    'published' => ['badge-published', '✅', 'Published'],
                                    'rejected' => ['badge-rejected', '❌', 'Rejected'],
                                    'archived' => ['badge-archived', '📦', 'Archived'],
                                ];
                                [$cls, $emoji, $label] = $statusMap[$doc->status] ?? ['badge-draft', '?', $doc->status];
                                ?>
                                <span class="badge <?= $cls ?>"><?= $emoji ?> <?= $label ?></span>
                            </td>
                            <td class="hidden md:table-cell">
                                <span style="font-size: 0.75rem; color: #374151; font-family: 'JetBrains Mono';">
                                    <?= $doc->created->format('d M Y') ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentDocs->toArray())): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 32px; color: #374151;">
                                <div style="font-size: 2rem; margin-bottom: 8px;">📭</div>
                                Belum ada dokumen
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right column -->
        <div class="space-y-4 animate-fade-up delay-3">

            <!-- Pending Approvals -->
            <?php if (!empty($myPendingApprovals) && count($myPendingApprovals) > 0): ?>
            <div class="glass rounded-2xl overflow-hidden" style="border: 1px solid rgba(251,191,36,0.15);">
                <div class="p-4 border-b border-white/5">
                    <h3 style="font-weight: 700; color: #fbbf24; font-size: 0.9rem;">⏳ Menunggu Aksimu</h3>
                    <p style="font-size: 0.72rem; color: #4a5568; margin-top: 2px;"><?= count($myPendingApprovals) ?> item pending</p>
                </div>
                <div class="p-4 space-y-3">
                    <?php foreach ($myPendingApprovals as $approval): ?>
                    <div style="padding: 12px; background: rgba(251,191,36,0.05); border: 1px solid rgba(251,191,36,0.15); border-radius: 10px;">
                        <div style="font-size: 0.82rem; font-weight: 600; color: #e2e8f0; margin-bottom: 4px;">
                            <?= h(strlen($approval->document->title) > 30 ? substr($approval->document->title, 0, 30) . '...' : $approval->document->title) ?>
                        </div>
                        <div style="font-size: 0.7rem; color: #4a5568; margin-bottom: 10px;">
                            Level: <span style="color: #fbbf24;"><?= h($approval->level) ?></span>
                        </div>
                        <a href="/documents/<?= $approval->document_id ?>" class="btn btn-ghost" style="padding: 6px 12px; font-size: 0.72rem; width: 100%; justify-content: center;">
                            Review Sekarang →
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div class="glass rounded-2xl p-5">
                <h3 style="font-weight: 700; color: white; font-size: 0.9rem; margin-bottom: 14px;">⚡ Quick Actions</h3>
                <div class="space-y-2">
                    <?php if (in_array($currentRole, ['admin', 'owner'])): ?>
                    <a href="/documents/add" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 0.82rem;">
                        <i data-lucide="upload" width="14" height="14"></i>
                        Upload Dokumen
                    </a>
                    <?php endif; ?>
                    <a href="/documents" class="btn btn-ghost" style="width: 100%; justify-content: center; font-size: 0.82rem;">
                        <i data-lucide="search" width="14" height="14"></i>
                        Cari Dokumen
                    </a>
                    <?php if (in_array($currentRole, ['reviewer', 'approver', 'admin'])): ?>
                    <a href="/approvals/queue" class="btn btn-ghost" style="width: 100%; justify-content: center; font-size: 0.82rem; border-color: rgba(251,191,36,0.2); color: #fbbf24;">
                        <i data-lucide="check-square" width="14" height="14"></i>
                        Approval Queue
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Activity (admin only) -->
            <?php if ($currentRole === 'admin' && !empty($recentActivity)): ?>
            <div class="glass rounded-2xl overflow-hidden">
                <div class="p-4 border-b border-white/5">
                    <h3 style="font-weight: 700; color: white; font-size: 0.9rem;">🛡️ Recent Activity</h3>
                </div>
                <div class="p-4 space-y-3">
                    <?php foreach (array_slice($recentActivity->toArray(), 0, 5) as $log): ?>
                    <div style="display: flex; gap: 10px; align-items: flex-start;">
                        <div style="width: 6px; height: 6px; border-radius: 50%; background: #00f5ff; margin-top: 6px; flex-shrink: 0;"></div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 0.77rem; color: #94a3b8; line-height: 1.4;">
                                <span style="color: #00f5ff; font-weight: 600;"><?= h($log->user->name ?? 'System') ?></span>
                                · <?= h($log->action) ?>
                                <span style="color: #374151;"> — <?= h(substr($log->description ?? '', 0, 40)) ?></span>
                            </div>
                            <div style="font-size: 0.65rem; color: #374151; font-family: 'JetBrains Mono'; margin-top: 2px;">
                                <?= $log->created->format('d M, H:i') ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>
