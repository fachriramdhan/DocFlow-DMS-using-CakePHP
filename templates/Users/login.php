<?php $this->assign('title', 'Login — DocFlow DMS'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — DocFlow DMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Syne:wght@700;800&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Space Grotesk', sans-serif;
            background: #050508;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #e2e8f0;
        }

        /* Animated background */
        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            animation: orbFloat 15s ease-in-out infinite;
            pointer-events: none;
        }
        .orb-1 { width: 500px; height: 500px; background: rgba(0,245,255,0.06); top: -100px; left: -100px; animation-delay: 0s; }
        .orb-2 { width: 400px; height: 400px; background: rgba(255,0,110,0.05); bottom: -100px; right: -100px; animation-delay: 5s; }
        .orb-3 { width: 300px; height: 300px; background: rgba(139,92,246,0.06); top: 50%; left: 50%; animation-delay: 10s; }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0,0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }

        .login-card {
            background: rgba(13, 13, 20, 0.85);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 24px;
            padding: 48px;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 10;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5), 0 0 0 1px rgba(0,245,255,0.05);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .brand-logo {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, #00f5ff, #0080ff);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 0 30px rgba(0,245,255,0.4);
            animation: pulse-glow 3s ease-in-out infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 30px rgba(0,245,255,0.4); }
            50% { box-shadow: 0 0 50px rgba(0,245,255,0.6), 0 0 80px rgba(0,245,255,0.2); }
        }

        .input-field {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 14px 16px;
            color: #e2e8f0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .input-field:focus {
            outline: none;
            border-color: rgba(0,245,255,0.5);
            background: rgba(0,245,255,0.04);
            box-shadow: 0 0 0 3px rgba(0,245,255,0.08);
        }
        .input-field::placeholder { color: #374151; }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #00f5ff, #0080ff);
            color: #050508;
            font-weight: 700;
            font-size: 0.9rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 20px rgba(0,245,255,0.3);
            font-family: 'Space Grotesk', sans-serif;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,245,255,0.4); }
        .btn-login:active { transform: translateY(0); }

        .flash-error {
            background: rgba(248,113,113,0.1);
            border: 1px solid rgba(248,113,113,0.3);
            color: #f87171;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .demo-accounts {
            margin-top: 24px;
            padding: 16px;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px;
        }

        @media (max-width: 480px) {
            .login-card { margin: 16px; padding: 32px 24px; }
        }
    </style>
</head>
<body>
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>
    <div class="bg-orb orb-3"></div>

    <div class="login-card">
        <!-- Logo -->
        <div class="brand-logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#050508" stroke-width="2.5" stroke-linecap="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
                <polyline points="10 9 9 9 8 9"/>
            </svg>
        </div>

        <!-- Heading -->
        <div class="text-center mb-8">
            <h1 style="font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.75rem; color: white; line-height: 1.2;">
                Welcome back 👋
            </h1>
            <p style="color: #4a5568; font-size: 0.875rem; margin-top: 8px;">
                Masuk ke <span style="color: #00f5ff; font-weight: 600;">DocFlow DMS</span>
            </p>
        </div>

        <!-- Flash error -->
        <?= $this->Flash->render() ?>

        <!-- Form -->
        <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'login']]) ?>

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono', monospace;">Email</label>
            <?= $this->Form->email('email', [
                'class' => 'input-field',
                'placeholder' => 'nama@email.com',
                'required' => true,
                'autocomplete' => 'email'
            ]) ?>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'JetBrains Mono', monospace;">Password</label>
            <?= $this->Form->password('password', [
                'class' => 'input-field',
                'placeholder' => '••••••••',
                'required' => true,
                'autocomplete' => 'current-password'
            ]) ?>
        </div>

        <button type="submit" class="btn-login">
            🚀 Masuk Sekarang
        </button>

        <?= $this->Form->end() ?>

        <!-- Demo accounts -->
        <div class="demo-accounts">
            <p style="font-size: 0.7rem; color: #374151; text-transform: uppercase; letter-spacing: 1px; font-family: 'JetBrains Mono', monospace; margin-bottom: 10px;">Demo Accounts</p>
            <div style="display: grid; gap: 6px; font-size: 0.75rem;">
                <?php
                $demos = [
                    ['admin@dms.local', 'admin123', 'admin', '#ff006e'],
                    ['owner@dms.local', 'owner123', 'owner', '#00f5ff'],
                    ['reviewer@dms.local', 'reviewer123', 'reviewer', '#fbbf24'],
                    ['approver@dms.local', 'approver123', 'approver', '#b5ff00'],
                ];
                foreach ($demos as [$email, $pass, $role, $color]):
                ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 4px 8px; background: rgba(255,255,255,0.02); border-radius: 6px;">
                    <span style="color: #4a5568;"><?= $email ?></span>
                    <span style="font-family: 'JetBrains Mono'; color: <?= $color ?>; font-size: 0.65rem;"><?= $role ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <p style="font-size: 0.65rem; color: #374151; margin-top: 8px; font-family: 'JetBrains Mono';">pw format: [role]123</p>
        </div>
    </div>
</body>
</html>
