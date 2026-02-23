<?php $this->assign('title', 'Approval Queue — DocFlow'); ?>

<div class="space-y-6">
    <div class="animate-fade-up">
        <h1 style="font-family: 'Syne'; font-size: 1.75rem; font-weight: 800; color: white;">⏳ Approval Queue</h1>
        <p style="color: #4a5568; font-size: 0.85rem; margin-top: 4px;">Dokumen yang menunggu tindakanmu</p>
    </div>

    <!-- Pending -->
    <div class="animate-fade-up delay-1">
        <div class="flex items-center gap-3 mb-4">
            <h2 style="font-weight: 700; color: #fbbf24; font-size: 1rem;">🔔 Menunggu Aksi</h2>
            <span class="badge badge-review"><?= count($pending->toArray()) ?> item</span>
        </div>

        <?php if (count($pending->toArray()) > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach ($pending as $item): ?>
            <div class="glass rounded-2xl p-5" style="border: 1px solid rgba(251,191,36,0.15);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div style="flex: 1; min-width: 0;">
                        <div style="font-size: 0.65rem; color: #374151; font-family: 'JetBrains Mono'; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                            <?= h($item->document->doc_number ?? '-') ?>
                        </div>
                        <h3 style="font-weight: 700; color: white; font-size: 0.9rem; line-height: 1.3;">
                            <?= h(strlen($item->document->title) > 50 ? substr($item->document->title, 0, 50) . '…' : $item->document->title) ?>
                        </h3>
                        <div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">
                            Owner: <?= h($item->document->user->name ?? '-') ?>
                        </div>
                    </div>
                    <span class="badge badge-review" style="flex-shrink: 0; margin-left: 12px;">
                        Lvl <?= $item->sequence ?> — <?= ucfirst($item->level) ?>
                    </span>
                </div>

                <div style="display: flex; gap: 8px; margin-top: 4px;">
                    <a href="/documents/<?= $item->document_id ?>" class="btn btn-ghost" style="flex:1; justify-content: center; font-size: 0.75rem;">
                        <i data-lucide="eye" width="13" height="13"></i>
                        Lihat Dokumen
                    </a>
                </div>

                <div style="margin-top: 12px;">
                    <textarea id="queue_notes_<?= $item->id ?>" placeholder="Catatan (opsional)..." class="input-field" style="resize: none; height: 55px; font-size: 0.78rem; margin-bottom: 8px;"></textarea>
                    <div style="display: flex; gap: 8px;">
                        <?= $this->Form->create(null, ['url' => '/approvals/action/' . $item->id, 'method' => 'post', 'style' => 'flex:1']) ?>
                            <input type="hidden" name="action" value="approved">
                            <input type="hidden" name="notes" id="qa_<?= $item->id ?>">
                            <button type="submit" onclick="document.getElementById('qa_<?= $item->id ?>').value=document.getElementById('queue_notes_<?= $item->id ?>').value" class="btn btn-success" style="width:100%; justify-content: center; font-size: 0.75rem;">
                                ✅ Approve
                            </button>
                        <?= $this->Form->end() ?>
                        <?= $this->Form->create(null, ['url' => '/approvals/action/' . $item->id, 'method' => 'post', 'style' => 'flex:1']) ?>
                            <input type="hidden" name="action" value="rejected">
                            <input type="hidden" name="notes" id="qr_<?= $item->id ?>">
                            <button type="submit" onclick="document.getElementById('qr_<?= $item->id ?>').value=document.getElementById('queue_notes_<?= $item->id ?>').value" class="btn btn-danger" style="width:100%; justify-content: center; font-size: 0.75rem;">
                                ❌ Reject
                            </button>
                        <?= $this->Form->end() ?>
                    </div>
                </div>

                <div style="font-size: 0.65rem; color: #374151; font-family: 'JetBrains Mono'; margin-top: 10px; text-align: right;">
                    Masuk: <?= $item->created->format('d M Y, H:i') ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="glass rounded-2xl" style="padding: 48px; text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 12px;">🎉</div>
            <div style="font-weight: 700; color: #34d399; font-size: 1rem; margin-bottom: 4px;">Queue kosong!</div>
            <div style="font-size: 0.85rem; color: #374151;">Semua approval sudah diproses. Good job!</div>
        </div>
        <?php endif; ?>
    </div>

    <!-- History -->
    <div class="animate-fade-up delay-2">
        <h2 style="font-weight: 700; color: white; font-size: 1rem; margin-bottom: 16px;">📜 Riwayat Approval</h2>
        <div class="glass rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Dokumen</th>
                            <th>Level</th>
                            <th>Keputusan</th>
                            <th class="hidden md:table-cell">Catatan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $item): ?>
                        <tr>
                            <td>
                                <a href="/documents/<?= $item->document_id ?>" style="color: #e2e8f0; text-decoration:none; font-weight:600;">
                                    <?= h(strlen($item->document->title) > 35 ? substr($item->document->title, 0, 35) . '…' : $item->document->title) ?>
                                </a>
                            </td>
                            <td><span class="badge badge-review">Lvl <?= $item->sequence ?> <?= ucfirst($item->level) ?></span></td>
                            <td>
                                <?php if ($item->status === 'approved'): ?>
                                <span class="badge badge-published">✅ Approved</span>
                                <?php else: ?>
                                <span class="badge badge-rejected">❌ Rejected</span>
                                <?php endif; ?>
                            </td>
                            <td class="hidden md:table-cell">
                                <span style="font-size: 0.78rem; color: #64748b; font-style: italic;">
                                    <?= $item->notes ? '"' . h(substr($item->notes, 0, 40)) . '…"' : '—' ?>
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 0.72rem; color: #374151; font-family: 'JetBrains Mono';">
                                    <?= $item->acted_at ? $item->acted_at->format('d M Y') : '—' ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (count($history->toArray()) === 0): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 32px; color: #374151;">Belum ada riwayat</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>lucide.createIcons();</script>
