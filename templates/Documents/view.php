<?php $this->assign('title', h($document->title) . ' — DocFlow'); ?>

<div class="space-y-6">

    <!-- Back + header -->
    <div class="animate-fade-up">
        <a href="/documents" style="font-size: 0.8rem; color: #4a5568; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 16px; transition: color 0.2s;" onmouseover="this.style.color='#00f5ff'" onmouseout="this.style.color='#4a5568'">
            <i data-lucide="arrow-left" width="14" height="14"></i> Kembali ke Dokumen
        </a>

        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <?php
                    $statusMap = [
                        'draft' => ['badge-draft', '✏️ Draft'],
                        'under_review' => ['badge-review', '🔍 Under Review'],
                        'under_approval' => ['badge-approval', '⏳ Under Approval'],
                        'published' => ['badge-published', '✅ Published'],
                        'rejected' => ['badge-rejected', '❌ Rejected'],
                        'archived' => ['badge-archived', '📦 Archived'],
                    ];
                    [$cls, $label] = $statusMap[$document->status] ?? ['badge-draft', $document->status];
                    ?>
                    <span class="badge <?= $cls ?>"><?= $label ?></span>
                    <?php if ($document->is_confidential): ?>
                    <span class="badge" style="background: rgba(255,0,110,0.1); color: #ff006e; border-color: rgba(255,0,110,0.2);">🔒 Confidential</span>
                    <?php endif; ?>
                </div>
                <h1 style="font-family: 'Syne'; font-size: 1.6rem; font-weight: 800; color: white; line-height: 1.2;">
                    <?= h($document->title) ?>
                </h1>
                <div style="font-size: 0.8rem; color: #374151; font-family: 'JetBrains Mono'; margin-top: 6px;">
                    <?= h($document->doc_number) ?> · v<?= h($document->current_version) ?>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="flex gap-2 flex-wrap">
                <?php if (in_array($role, ['admin', 'owner']) && $document->status === 'draft'): ?>
                <a href="/documents/<?= $document->id ?>/edit" class="btn btn-ghost">
                    <i data-lucide="edit" width="14" height="14"></i>
                    Edit
                </a>
                <?php endif; ?>
                <?php if ($document->status === 'published'): ?>
                <a href="/documents/<?= $document->id ?>/download" class="btn btn-success">
                    <i data-lucide="download" width="14" height="14"></i>
                    Download
                </a>
                <?php endif; ?>
                <?php if (in_array($role, ['admin', 'owner']) && $document->status === 'draft'): ?>
                <button onclick="document.getElementById('submitModal').style.display='flex'" class="btn btn-primary">
                    <i data-lucide="send" width="14" height="14"></i>
                    Submit untuk Review
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Document info -->
        <div class="lg:col-span-2 space-y-4">

            <!-- Details card -->
            <div class="glass rounded-2xl p-6 animate-fade-up delay-1">
                <h3 style="font-weight: 700; color: white; font-size: 0.9rem; margin-bottom: 16px;">📋 Detail Dokumen</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php
                    $details = [
                        ['label' => 'Kategori', 'value' => $document->category, 'icon' => 'tag'],
                        ['label' => 'Owner', 'value' => $document->user->name ?? '-', 'icon' => 'user'],
                        ['label' => 'Dibuat', 'value' => $document->created->format('d M Y, H:i'), 'icon' => 'calendar'],
                        ['label' => 'Diperbarui', 'value' => $document->modified->format('d M Y, H:i'), 'icon' => 'clock'],
                    ];
                    foreach ($details as $detail):
                    ?>
                    <div style="padding: 14px; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.04); border-radius: 10px;">
                        <div style="font-size: 0.65rem; color: #374151; text-transform: uppercase; letter-spacing: 1px; font-family: 'JetBrains Mono'; margin-bottom: 6px;"><?= $detail['label'] ?></div>
                        <div style="font-weight: 600; color: #94a3b8;"><?= h($detail['value']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($document->description): ?>
                <div style="margin-top: 16px; padding: 14px; background: rgba(255,255,255,0.02); border-radius: 10px; border: 1px solid rgba(255,255,255,0.04);">
                    <div style="font-size: 0.65rem; color: #374151; text-transform: uppercase; letter-spacing: 1px; font-family: 'JetBrains Mono'; margin-bottom: 8px;">Deskripsi</div>
                    <p style="color: #64748b; font-size: 0.875rem; line-height: 1.6;"><?= h($document->description) ?></p>
                </div>
                <?php endif; ?>
            </div>

            <!-- File Versions -->
            <?php if (!empty($document->document_versions)): ?>
            <div class="glass rounded-2xl overflow-hidden animate-fade-up delay-2">
                <div class="p-5 border-b border-white/5">
                    <h3 style="font-weight: 700; color: white; font-size: 0.9rem;">📁 Riwayat Versi</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Versi</th>
                            <th>File</th>
                            <th class="hidden sm:table-cell">Checksum</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_reverse($document->document_versions) as $version): ?>
                        <tr>
                            <td>
                                <span style="font-family: 'JetBrains Mono'; color: #00f5ff; font-weight: 600; font-size: 0.8rem;">v<?= h($version->version) ?></span>
                            </td>
                            <td>
                                <div style="font-size: 0.82rem; color: #e2e8f0;"><?= h($version->file_name) ?></div>
                                <?php if ($version->file_size): ?>
                                <div style="font-size: 0.65rem; color: #374151; font-family: 'JetBrains Mono';">
                                    <?= round($version->file_size / 1024, 1) ?> KB
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="hidden sm:table-cell">
                                <span style="font-size: 0.65rem; color: #374151; font-family: 'JetBrains Mono';">
                                    <?= substr($version->checksum, 0, 16) ?>…
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 0.72rem; color: #374151; font-family: 'JetBrains Mono';">
                                    <?= $version->created->format('d M Y') ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right: Approval flow -->
        <div class="space-y-4 animate-fade-up delay-3">

            <!-- Approval flow -->
            <div class="glass rounded-2xl p-5">
                <h3 style="font-weight: 700; color: white; font-size: 0.9rem; margin-bottom: 16px;">🔄 Alur Persetujuan</h3>

                <?php if (!empty($document->document_approvals)): ?>
                <div class="space-y-3">
                    <?php foreach ($document->document_approvals as $approval): ?>
                    <?php
                    $statusColors = [
                        'pending' => ['#fbbf24', 'rgba(251,191,36,0.1)', 'rgba(251,191,36,0.2)'],
                        'approved' => ['#34d399', 'rgba(52,211,153,0.1)', 'rgba(52,211,153,0.2)'],
                        'rejected' => ['#f87171', 'rgba(248,113,113,0.1)', 'rgba(248,113,113,0.2)'],
                        'waiting' => ['#4a5568', 'rgba(74,85,104,0.1)', 'rgba(74,85,104,0.2)'],
                    ];
                    [$color, $bg, $border] = $statusColors[$approval->status] ?? ['#4a5568', 'rgba(74,85,104,0.1)', 'rgba(74,85,104,0.2)'];
                    $statusEmoji = ['pending' => '⏳', 'approved' => '✅', 'rejected' => '❌', 'waiting' => '⏸️'];
                    ?>
                    <div style="padding: 14px; background: <?= $bg ?>; border: 1px solid <?= $border ?>; border-radius: 12px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                            <div>
                                <div style="font-size: 0.65rem; color: #4a5568; text-transform: uppercase; font-family: 'JetBrains Mono'; letter-spacing: 1px;">
                                    Step <?= $approval->sequence ?> — <?= h($approval->level) ?>
                                </div>
                                <div style="font-weight: 600; color: white; font-size: 0.85rem; margin-top: 2px;">
                                    <?= h($approval->user->name ?? 'Unknown') ?>
                                </div>
                            </div>
                            <span style="font-size: 0.65rem; padding: 3px 8px; border-radius: 20px; font-family: 'JetBrains Mono'; font-weight: 600; background: <?= $bg ?>; color: <?= $color ?>; border: 1px solid <?= $border ?>;">
                                <?= $statusEmoji[$approval->status] ?? '?' ?> <?= strtoupper($approval->status) ?>
                            </span>
                        </div>
                        <?php if ($approval->notes): ?>
                        <div style="font-size: 0.75rem; color: #64748b; font-style: italic; margin-top: 6px; padding: 6px 8px; background: rgba(0,0,0,0.2); border-radius: 6px;">
                            "<?= h($approval->notes) ?>"
                        </div>
                        <?php endif; ?>
                        <?php if ($approval->acted_at): ?>
                        <div style="font-size: 0.65rem; color: #374151; font-family: 'JetBrains Mono'; margin-top: 6px;">
                            <?= $approval->acted_at->format('d M Y, H:i') ?>
                        </div>
                        <?php endif; ?>

                        <!-- Action buttons for current approver -->
                        <?php if ($approval->status === 'pending' && $approval->approver_id === $userId): ?>
                        <div style="margin-top: 12px; display: flex; gap: 8px;" x-data="{ showNotes: false, notes: '' }">
                            <button @click="showNotes = !showNotes" class="btn btn-ghost" style="flex: 1; justify-content: center; font-size: 0.75rem;">
                                Tambah Catatan
                            </button>
                        </div>
                        <div x-data="{ showForm: false, notes: '' }">
                            <div style="margin-top: 8px;">
                                <textarea x-model="notes" placeholder="Catatan (opsional)..." class="input-field" style="resize: none; height: 60px; font-size: 0.8rem;" id="notes_<?= $approval->id ?>"></textarea>
                            </div>
                            <div style="display: flex; gap: 8px; margin-top: 8px;">
                                <?= $this->Form->create(null, ['url' => '/approvals/action/' . $approval->id, 'method' => 'post', 'style' => 'flex:1;']) ?>
                                    <input type="hidden" name="action" value="approved">
                                    <input type="hidden" name="notes" id="notes_approve_<?= $approval->id ?>">
                                    <button type="submit" onclick="document.getElementById('notes_approve_<?= $approval->id ?>').value=document.getElementById('notes_<?= $approval->id ?>').value" class="btn btn-success" style="width:100%; justify-content: center; font-size: 0.75rem;">
                                        ✅ Approve
                                    </button>
                                <?= $this->Form->end() ?>
                                <?= $this->Form->create(null, ['url' => '/approvals/action/' . $approval->id, 'method' => 'post', 'style' => 'flex:1;']) ?>
                                    <input type="hidden" name="action" value="rejected">
                                    <input type="hidden" name="notes" id="notes_reject_<?= $approval->id ?>">
                                    <button type="submit" onclick="document.getElementById('notes_reject_<?= $approval->id ?>').value=document.getElementById('notes_<?= $approval->id ?>').value" class="btn btn-danger" style="width:100%; justify-content: center; font-size: 0.75rem;">
                                        ❌ Reject
                                    </button>
                                <?= $this->Form->end() ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div style="text-align: center; padding: 24px; color: #374151;">
                    <div style="font-size: 2rem; margin-bottom: 8px;">📤</div>
                    <div style="font-size: 0.8rem;">Belum disubmit untuk review</div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Delete (admin/owner only) -->
            <?php if (in_array($role, ['admin', 'owner'])): ?>
            <div class="glass rounded-2xl p-5" style="border-color: rgba(248,113,113,0.1);">
                <h3 style="font-weight: 700; color: #f87171; font-size: 0.85rem; margin-bottom: 10px;">⚠️ Danger Zone</h3>
                <?= $this->Form->create(null, ['url' => '/documents/' . $document->id, 'method' => 'post']) ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center; font-size: 0.8rem;"
                        onclick="return confirm('Yakin mau hapus dokumen ini? Aksi ini tidak bisa dibatalkan!')">
                        <i data-lucide="trash-2" width="14" height="14"></i>
                        Hapus Dokumen
                    </button>
                <?= $this->Form->end() ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Submit for review modal -->
<?php if (in_array($role, ['admin', 'owner']) && $document->status === 'draft'): ?>
<div id="submitModal" style="display:none; position:fixed; inset:0; background: rgba(0,0,0,0.8); z-index: 100; align-items: center; justify-content: center; padding: 16px;" onclick="if(event.target===this)this.style.display='none'">
    <div class="glass-bright" style="border-radius: 20px; padding: 32px; max-width: 440px; width: 100%;">
        <h3 style="font-family: 'Syne'; font-size: 1.25rem; font-weight: 800; color: white; margin-bottom: 8px;">📤 Submit untuk Review</h3>
        <p style="color: #4a5568; font-size: 0.85rem; margin-bottom: 24px;">Pilih Reviewer dan Approver untuk dokumen ini.</p>

        <?= $this->Form->create(null, ['url' => '/documents/' . $document->id . '/submit', 'method' => 'post']) ?>
        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Pilih Reviewer</label>
            <select name="reviewer_id" class="input-field" required>
                <option value="">-- Pilih Reviewer --</option>
                <?php
                $reviewerTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Users');
                $reviewers = $reviewerTable->find()->where(['role IN' => ['reviewer', 'admin']])->all();
                foreach ($reviewers as $r):
                ?>
                <option value="<?= $r->id ?>"><?= h($r->name) ?> (<?= h($r->department) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Pilih Approver</label>
            <select name="approver_id" class="input-field" required>
                <option value="">-- Pilih Approver --</option>
                <?php
                $approvers = $reviewerTable->find()->where(['role IN' => ['approver', 'admin']])->all();
                foreach ($approvers as $a):
                ?>
                <option value="<?= $a->id ?>"><?= h($a->name) ?> (<?= h($a->department) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display: flex; gap: 12px;">
            <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                🚀 Submit!
            </button>
            <button type="button" onclick="document.getElementById('submitModal').style.display='none'" class="btn btn-ghost" style="flex: 1; justify-content: center;">
                Batal
            </button>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>
<?php endif; ?>

<script>lucide.createIcons();</script>
