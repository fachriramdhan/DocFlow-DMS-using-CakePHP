<?php $this->assign('title', 'Edit Dokumen — DocFlow'); ?>

<div class="space-y-6">
    <div class="animate-fade-up">
        <a href="/documents/<?= $document->id ?>" style="font-size: 0.8rem; color: #4a5568; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 16px;" onmouseover="this.style.color='#00f5ff'" onmouseout="this.style.color='#4a5568'">
            <i data-lucide="arrow-left" width="14" height="14"></i> Kembali
        </a>
        <h1 style="font-family: 'Syne'; font-size: 1.75rem; font-weight: 800; color: white;">✏️ Edit Dokumen</h1>
        <p style="color: #4a5568; font-size: 0.85rem; margin-top: 4px;"><?= h($document->doc_number) ?></p>
    </div>

    <div class="max-w-2xl animate-fade-up delay-1">
        <?= $this->Form->create($document, ['url' => '/documents/' . $document->id, 'method' => 'put']) ?>

        <div class="glass rounded-2xl p-6 space-y-5">
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Judul Dokumen *</label>
                <?= $this->Form->text('title', ['class' => 'input-field', 'required' => true]) ?>
            </div>
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Kategori *</label>
                <?= $this->Form->select('category', [
                    'SOP' => '📋 SOP', 'Policy' => '📜 Policy', 'Manual' => '📖 Manual',
                    'Report' => '📊 Report', 'Form' => '📝 Form', 'Contract' => '🤝 Contract', 'Other' => '📌 Other',
                ], ['class' => 'input-field', 'required' => true]) ?>
            </div>
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Deskripsi</label>
                <?= $this->Form->textarea('description', ['class' => 'input-field', 'rows' => 4, 'style' => 'resize:vertical;']) ?>
            </div>
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                    <i data-lucide="save" width="16" height="16"></i> Simpan Perubahan
                </button>
                <a href="/documents/<?= $document->id ?>" class="btn btn-ghost" style="flex: 1; justify-content: center;">Batal</a>
            </div>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>
<script>lucide.createIcons();</script>
