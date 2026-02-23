<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->fetch('title', 'DMS — Document Hub') ?></title>

    <!-- Fonts: Gen-Z vibes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'display': ['Syne', 'sans-serif'],
                        'body': ['Space Grotesk', 'sans-serif'],
                        'mono': ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        neon: {
                            cyan: '#00f5ff',
                            pink: '#ff006e',
                            lime: '#b5ff00',
                            purple: '#8b5cf6',
                        },
                        dark: {
                            900: '#050508',
                            800: '#0d0d14',
                            700: '#151520',
                            600: '#1e1e2e',
                            500: '#2a2a3d',
                            400: '#393952',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <style>
        :root {
            --neon-cyan: #00f5ff;
            --neon-pink: #ff006e;
            --neon-lime: #b5ff00;
            --neon-purple: #8b5cf6;
            --bg-base: #050508;
            --bg-card: rgba(13, 13, 20, 0.8);
            --border-glow: rgba(0, 245, 255, 0.2);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background-color: var(--bg-base);
            color: #e2e8f0;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated gradient background */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(ellipse at 20% 20%, rgba(0, 245, 255, 0.04) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(255, 0, 110, 0.04) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(139, 92, 246, 0.03) 0%, transparent 60%);
            animation: bgFloat 20s ease-in-out infinite;
            z-index: -1;
            pointer-events: none;
        }

        @keyframes bgFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(2%, 3%) rotate(1deg); }
            66% { transform: translate(-2%, -2%) rotate(-1deg); }
        }

        /* Glassmorphism card */
        .glass {
            background: rgba(13, 13, 20, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.06);
        }

        .glass-bright {
            background: rgba(21, 21, 32, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 245, 255, 0.12);
        }

        /* Neon glow effects */
        .glow-cyan { box-shadow: 0 0 20px rgba(0, 245, 255, 0.3), 0 0 40px rgba(0, 245, 255, 0.1); }
        .glow-pink { box-shadow: 0 0 20px rgba(255, 0, 110, 0.3), 0 0 40px rgba(255, 0, 110, 0.1); }
        .glow-lime { box-shadow: 0 0 20px rgba(181, 255, 0, 0.3), 0 0 40px rgba(181, 255, 0, 0.1); }
        .glow-purple { box-shadow: 0 0 20px rgba(139, 92, 246, 0.3), 0 0 40px rgba(139, 92, 246, 0.1); }
        .text-glow-cyan { text-shadow: 0 0 20px rgba(0, 245, 255, 0.8); }
        .text-glow-pink { text-shadow: 0 0 20px rgba(255, 0, 110, 0.8); }

        /* Sidebar */
        .sidebar {
            background: rgba(9, 9, 15, 0.95);
            border-right: 1px solid rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 10px;
            color: #8892a4;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .nav-item:hover {
            background: rgba(0, 245, 255, 0.08);
            color: #00f5ff;
        }

        .nav-item.active {
            background: rgba(0, 245, 255, 0.1);
            color: #00f5ff;
            border: 1px solid rgba(0, 245, 255, 0.2);
        }

        /* Status badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .badge-draft { background: rgba(100,116,139,0.2); color: #94a3b8; border: 1px solid rgba(100,116,139,0.3); }
        .badge-review { background: rgba(251,191,36,0.15); color: #fbbf24; border: 1px solid rgba(251,191,36,0.3); }
        .badge-approval { background: rgba(139,92,246,0.15); color: #a78bfa; border: 1px solid rgba(139,92,246,0.3); }
        .badge-published { background: rgba(52,211,153,0.15); color: #34d399; border: 1px solid rgba(52,211,153,0.3); }
        .badge-rejected { background: rgba(248,113,113,0.15); color: #f87171; border: 1px solid rgba(248,113,113,0.3); }
        .badge-archived { background: rgba(107,114,128,0.15); color: #9ca3af; border: 1px solid rgba(107,114,128,0.3); }

        /* Role badges */
        .role-admin { background: rgba(255,0,110,0.15); color: #ff006e; border: 1px solid rgba(255,0,110,0.3); }
        .role-owner { background: rgba(0,245,255,0.15); color: #00f5ff; border: 1px solid rgba(0,245,255,0.3); }
        .role-reviewer { background: rgba(251,191,36,0.15); color: #fbbf24; border: 1px solid rgba(251,191,36,0.3); }
        .role-approver { background: rgba(181,255,0,0.15); color: #b5ff00; border: 1px solid rgba(181,255,0,0.3); }
        .role-viewer { background: rgba(107,114,128,0.15); color: #9ca3af; border: 1px solid rgba(107,114,128,0.3); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #00f5ff, #0080ff);
            color: #050508;
            box-shadow: 0 4px 20px rgba(0, 245, 255, 0.3);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0, 245, 255, 0.4); }

        .btn-danger {
            background: linear-gradient(135deg, #ff006e, #cc0055);
            color: white;
            box-shadow: 0 4px 20px rgba(255, 0, 110, 0.3);
        }
        .btn-danger:hover { transform: translateY(-2px); }

        .btn-success {
            background: linear-gradient(135deg, #b5ff00, #22c55e);
            color: #050508;
            box-shadow: 0 4px 20px rgba(181, 255, 0, 0.3);
        }
        .btn-success:hover { transform: translateY(-2px); }

        .btn-ghost {
            background: rgba(255,255,255,0.05);
            color: #94a3b8;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.1); color: #e2e8f0; }

        /* Input fields */
        .input-field {
            width: 100%;
            background: rgba(13, 13, 20, 0.8);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            padding: 12px 16px;
            color: #e2e8f0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.9rem;
            transition: border-color 0.2s ease;
        }
        .input-field:focus {
            outline: none;
            border-color: rgba(0, 245, 255, 0.4);
            box-shadow: 0 0 0 3px rgba(0, 245, 255, 0.08);
        }
        .input-field::placeholder { color: #4a5568; }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 0.7rem;
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #4a5568;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .data-table td {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            font-size: 0.875rem;
            color: #94a3b8;
        }
        .data-table tr:hover td { background: rgba(0, 245, 255, 0.02); }
        .data-table td:first-child { color: #e2e8f0; font-weight: 500; }

        /* Stat cards */
        .stat-card {
            padding: 24px;
            border-radius: 16px;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            opacity: 0.08;
        }

        /* Flash messages */
        .flash-success {
            background: rgba(52,211,153,0.1);
            border: 1px solid rgba(52,211,153,0.3);
            color: #34d399;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .flash-error {
            background: rgba(248,113,113,0.1);
            border: 1px solid rgba(248,113,113,0.3);
            color: #f87171;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(0, 245, 255, 0.3); }

        /* Mobile sidebar overlay */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            z-index: 40;
            backdrop-filter: blur(4px);
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-fade-up { animation: fadeInUp 0.4s ease forwards; }
        .animate-slide-left { animation: slideInLeft 0.3s ease forwards; }

        /* Stagger delays */
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .delay-4 { animation-delay: 0.4s; opacity: 0; }

        /* Progress indicator */
        .approval-step {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .step-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 2px solid;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { position: fixed; left: -280px; top: 0; height: 100vh; width: 260px; z-index: 50; transition: left 0.3s ease; }
            .sidebar.open { left: 0; }
            .main-content { margin-left: 0 !important; }
        }
        @media (min-width: 768px) and (max-width: 1024px) {
            .sidebar { width: 60px; }
            .sidebar .nav-label { display: none; }
            .sidebar .brand-text { display: none; }
            .main-content { margin-left: 60px; }
        }
    </style>

    <?= $this->fetch('styles') ?>
</head>
<body x-data="{ sidebarOpen: false }" class="dark">

<?php if ($currentUser): ?>
<!-- Mobile sidebar overlay -->
<div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="sidebarOpen = false" class="sidebar-overlay lg:hidden" style="display:none;"></div>

<!-- Sidebar -->
<aside class="sidebar fixed top-0 left-0 h-full w-64 flex flex-col z-50 lg:translate-x-0 transition-transform duration-300"
       :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
       style="transform: translateX(-100%);"
       x-bind:style="sidebarOpen || window.innerWidth >= 1024 ? 'transform: translateX(0)' : 'transform: translateX(-100%)'">

    <!-- Brand -->
    <div class="p-6 border-b border-white/5">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center glow-cyan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#050508" stroke-width="2.5" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <div class="nav-label">
                <div class="font-display font-800 text-white text-sm leading-none">DocFlow</div>
                <div class="text-xs text-slate-500 font-mono mt-0.5">v2.0 Gen-Z</div>
            </div>
        </div>
    </div>

    <!-- User info -->
    <div class="p-4 mx-4 mt-4 rounded-xl glass mb-2">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center text-xs font-bold text-white">
                <?= strtoupper(substr($currentUser->name ?? 'U', 0, 1)) ?>
            </div>
            <div class="nav-label min-w-0">
                <div class="text-xs font-semibold text-white truncate"><?= h($currentUser->name ?? 'User') ?></div>
                <span class="badge badge-<?= h($currentUser->role ?? 'viewer') ?>" style="font-size:0.6rem; padding: 2px 6px;">
                    <?= h($currentUser->role ?? 'viewer') ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Nav Links -->
    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        <a href="/dashboard" class="nav-item <?= $this->request->getPath() === '/dashboard' ? 'active' : '' ?>">
            <i data-lucide="layout-dashboard" width="16" height="16"></i>
            <span class="nav-label">Dashboard</span>
        </a>
        <a href="/documents" class="nav-item <?= str_starts_with($this->request->getPath(), '/documents') ? 'active' : '' ?>">
            <i data-lucide="file-text" width="16" height="16"></i>
            <span class="nav-label">Dokumen</span>
        </a>

        <?php if (in_array($currentUser->role ?? '', ['reviewer', 'approver', 'admin'])): ?>
        <a href="/approvals/queue" class="nav-item <?= str_starts_with($this->request->getPath(), '/approvals') ? 'active' : '' ?>">
            <i data-lucide="check-circle" width="16" height="16"></i>
            <span class="nav-label">Approval Queue</span>
        </a>
        <?php endif; ?>

        <?php if (in_array($currentUser->role ?? '', ['admin', 'owner'])): ?>
        <a href="/documents/add" class="nav-item">
            <i data-lucide="upload" width="16" height="16"></i>
            <span class="nav-label">Upload Dokumen</span>
        </a>
        <?php endif; ?>

        <?php if (($currentUser->role ?? '') === 'admin'): ?>
        <div class="pt-4 pb-2">
            <div class="text-xs font-mono text-slate-600 uppercase tracking-widest px-2">Admin Zone</div>
        </div>
        <a href="/users" class="nav-item">
            <i data-lucide="users" width="16" height="16"></i>
            <span class="nav-label">Manajemen User</span>
        </a>
        <a href="/audit-logs" class="nav-item">
            <i data-lucide="shield" width="16" height="16"></i>
            <span class="nav-label">Audit Logs</span>
        </a>
        <?php endif; ?>
    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-white/5">
        <a href="/logout" class="nav-item text-slate-500 hover:text-red-400 hover:bg-red-900/20">
            <i data-lucide="log-out" width="16" height="16"></i>
            <span class="nav-label">Keluar</span>
        </a>
    </div>
</aside>

<!-- Main Content -->
<div class="lg:ml-64 min-h-screen flex flex-col main-content">

    <!-- Top bar (mobile) -->
    <header class="lg:hidden sticky top-0 z-30 glass border-b border-white/5 px-4 py-3 flex items-center justify-between">
        <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg glass-bright text-slate-400 hover:text-cyan-400 transition-colors">
            <i data-lucide="menu" width="20" height="20"></i>
        </button>
        <div class="font-display font-bold text-white">DocFlow</div>
        <a href="/profile" class="w-8 h-8 rounded-lg bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center text-xs font-bold text-white">
            <?= strtoupper(substr($currentUser->name ?? 'U', 0, 1)) ?>
        </a>
    </header>

    <!-- Flash messages -->
    <div class="px-6 pt-4">
        <?= $this->Flash->render() ?>
    </div>

    <!-- Page content -->
    <main class="flex-1 p-4 lg:p-6">
        <?= $this->fetch('content') ?>
    </main>

    <!-- Footer -->
    <footer class="px-6 py-4 border-t border-white/5 text-center">
        <span class="text-xs text-slate-600 font-mono">DocFlow DMS © 2026 — Built with 💙 PHP 8.3 + CakePHP 5</span>
    </footer>
</div>

<?php else: ?>
<!-- If not logged in, just show content (login page) -->
<?= $this->fetch('content') ?>
<?php endif; ?>

<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Re-init after Alpine updates
    document.addEventListener('alpine:updated', () => lucide.createIcons());

    // Sidebar for desktop: always show
    if (window.innerWidth >= 1024) {
        const sidebar = document.querySelector('aside.sidebar');
        if (sidebar) sidebar.style.transform = 'translateX(0)';
    }
</script>

<?= $this->fetch('scripts') ?>
</body>
</html>
