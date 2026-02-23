<?php $this->assign('title', 'Upload Dokumen — DocFlow'); ?>

<div class="space-y-6">
    <!-- Header -->
    <div class="animate-fade-up">
        <a href="/documents" style="font-size: 0.8rem; color: #4a5568; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 16px;" onmouseover="this.style.color='#00f5ff'" onmouseout="this.style.color='#4a5568'">
            <i data-lucide="arrow-left" width="14" height="14"></i> Kembali
        </a>
        <h1 style="font-family: 'Syne'; font-size: 1.75rem; font-weight: 800; color: white;">📤 Upload Dokumen Baru</h1>
        <p style="color: #4a5568; font-size: 0.85rem; margin-top: 4px;">Isi form berikut untuk menambahkan dokumen baru</p>
    </div>

    <div class="max-w-2xl animate-fade-up delay-1">
        <?= $this->Form->create($document, ['url' => '/documents/add', 'type' => 'file', 'id' => 'uploadForm']) ?>

        <div class="glass rounded-2xl p-6 space-y-5">

            <!-- Title -->
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Judul Dokumen *</label>
                <?= $this->Form->text('title', [
                    'class' => 'input-field',
                    'placeholder' => 'Contoh: SOP Pengadaan Barang v2.0',
                    'required' => true,
                ]) ?>
                <?= $this->Form->error('title', null, ['style' => 'color: #f87171; font-size: 0.75rem; margin-top: 4px;']) ?>
            </div>

            <!-- Category -->
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Kategori *</label>
                <?= $this->Form->select('category', [
                    'SOP' => '📋 SOP (Standard Operating Procedure)',
                    'Policy' => '📜 Policy',
                    'Manual' => '📖 Manual',
                    'Report' => '📊 Report',
                    'Form' => '📝 Form',
                    'Contract' => '🤝 Contract',
                    'Other' => '📌 Other',
                ], [
                    'class' => 'input-field',
                    'empty' => '-- Pilih Kategori --',
                    'required' => true,
                ]) ?>
            </div>

            <!-- Description -->
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Deskripsi</label>
                <?= $this->Form->textarea('description', [
                    'class' => 'input-field',
                    'placeholder' => 'Deskripsikan isi dokumen ini...',
                    'rows' => 3,
                    'style' => 'resize: vertical;',
                ]) ?>
            </div>

            <!-- Confidential toggle -->
            <div style="display: flex; align-items: center; gap: 12px; padding: 14px; background: rgba(255,0,110,0.05); border: 1px solid rgba(255,0,110,0.1); border-radius: 10px;">
                <?= $this->Form->checkbox('is_confidential', ['id' => 'confCheck', 'style' => 'width:16px; height:16px; accent-color: #ff006e;']) ?>
                <div>
                    <label for="confCheck" style="font-weight: 600; color: #e2e8f0; cursor: pointer; font-size: 0.875rem;">🔒 Tandai sebagai Confidential</label>
                    <div style="font-size: 0.75rem; color: #4a5568; margin-top: 2px;">Hanya bisa diakses oleh role tertentu</div>
                </div>
            </div>

            <!-- File upload -->
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">File Dokumen</label>
                <div id="dropZone" style="border: 2px dashed rgba(0,245,255,0.2); border-radius: 14px; padding: 32px; text-align: center; cursor: pointer; transition: all 0.2s; background: rgba(0,245,255,0.02);"
                     onclick="document.getElementById('fileInput').click()"
                     ondragover="event.preventDefault(); this.style.borderColor='rgba(0,245,255,0.6)'; this.style.background='rgba(0,245,255,0.05)';"
                     ondragleave="this.style.borderColor='rgba(0,245,255,0.2)'; this.style.background='rgba(0,245,255,0.02)';"
                     ondrop="handleDrop(event)">
                    <div style="font-size: 2rem; margin-bottom: 8px;">📁</div>
                    <div style="font-weight: 600; color: #64748b; font-size: 0.9rem;">Drag & drop file di sini</div>
                    <div style="font-size: 0.75rem; color: #374151; margin-top: 4px;">atau klik untuk pilih file</div>
                    <div style="font-size: 0.7rem; color: #1e293b; margin-top: 8px; font-family: 'JetBrains Mono';">PDF, DOC, DOCX, XLS, XLSX, PPT, TXT · max 10MB</div>
                    <div id="fileName" style="display:none; margin-top: 12px; padding: 8px 16px; background: rgba(0,245,255,0.1); border: 1px solid rgba(0,245,255,0.2); border-radius: 8px; font-size: 0.8rem; color: #00f5ff; font-family: 'JetBrains Mono';"></div>
                </div>
                <input type="file" id="fileInput" name="file" style="display:none;" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.png,.jpg"
                       onchange="showFileName(this)">
            </div>

            <!-- Submit -->
            <div style="display: flex; gap: 12px; padding-top: 8px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                    <i data-lucide="upload" width="16" height="16"></i>
                    Upload & Simpan
                </button>
                <a href="/documents" class="btn btn-ghost" style="flex: 1; justify-content: center;">
                    Batal
                </a>
            </div>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>

<script>
    lucide.createIcons();

    function showFileName(input) {
        const file = input.files[0];
        if (file) {
            const el = document.getElementById('fileName');
            el.textContent = '✅ ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            el.style.display = 'block';
            document.getElementById('dropZone').style.borderColor = 'rgba(0,245,255,0.5)';
        }
    }

    function handleDrop(event) {
        event.preventDefault();
        const zone = document.getElementById('dropZone');
        zone.style.borderColor = 'rgba(0,245,255,0.2)';
        zone.style.background = 'rgba(0,245,255,0.02)';
        const files = event.dataTransfer.files;
        if (files.length) {
            document.getElementById('fileInput').files = files;
            showFileName(document.getElementById('fileInput'));
        }
    }
</script>
