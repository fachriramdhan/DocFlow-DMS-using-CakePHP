<?php $this->assign('title', ($user->isNew() ? 'Tambah User' : 'Edit User') . ' — DocFlow'); ?>
<div class="space-y-6">
    <div class="animate-fade-up">
        <a href="/users" style="font-size: 0.8rem; color: #4a5568; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 16px;" onmouseover="this.style.color='#00f5ff'" onmouseout="this.style.color='#4a5568'">
            <i data-lucide="arrow-left" width="14" height="14"></i> Kembali
        </a>
        <h1 style="font-family: 'Syne'; font-size: 1.75rem; font-weight: 800; color: white;">
            <?= $user->isNew() ? '👤 Tambah User Baru' : '✏️ Edit User' ?>
        </h1>
    </div>

    <div class="max-w-lg animate-fade-up delay-1">
        <?php
        $formUrl = $user->isNew() ? '/users/add' : '/users/' . $user->id;
        $formMethod = $user->isNew() ? 'post' : 'put';
        echo $this->Form->create($user, ['url' => $formUrl, 'method' => $formMethod]);
        ?>
        <div class="glass rounded-2xl p-6 space-y-4">
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Nama Lengkap *</label>
                <?= $this->Form->text('name', ['class' => 'input-field', 'required' => true]) ?>
            </div>
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Email *</label>
                <?= $this->Form->email('email', ['class' => 'input-field', 'required' => true]) ?>
            </div>
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">
                    Password <?= $user->isNew() ? '*' : '(kosongkan jika tidak diganti)' ?>
                </label>
                <?= $this->Form->password('password', ['class' => 'input-field', 'required' => $user->isNew(), 'placeholder' => $user->isNew() ? 'Min. 6 karakter' : 'Biarkan kosong']) ?>
            </div>
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Role *</label>
                <?= $this->Form->select('role', array_combine($roles, array_map('ucfirst', $roles)), ['class' => 'input-field', 'required' => true]) ?>
            </div>
            <div>
                <label style="display: block; font-size: 0.75rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono';">Department</label>
                <?= $this->Form->text('department', ['class' => 'input-field', 'placeholder' => 'IT, Finance, Operations...']) ?>
            </div>
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                    <i data-lucide="save" width="16" height="16"></i>
                    <?= $user->isNew() ? 'Tambah User' : 'Simpan' ?>
                </button>
                <a href="/users" class="btn btn-ghost" style="flex: 1; justify-content: center;">Batal</a>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>
<script>lucide.createIcons();</script>
