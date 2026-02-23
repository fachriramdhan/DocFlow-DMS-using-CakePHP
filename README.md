# 📂 DocFlow DMS — Modern Document Management System

[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat&logo=php&logoColor=white)](https://php.net)
[![CakePHP](https://img.shields.io/badge/CakePHP-5.x-D33C43?style=flat)](https://cakephp.org)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white)](https://mysql.com)
[![MAMP](https://img.shields.io/badge/MAMP-macOS-gray?style=flat)](https://mamp.info)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

> Enterprise-grade Document Management System dengan tema **Gen-Z** — dark glassmorphism, neon colors, dan smooth animations. Dibangun dengan PHP 8.3 modern features dan CakePHP 5.

---

## 📸 Tampilan

| Halaman           | Deskripsi                                     |
| ----------------- | --------------------------------------------- |
| 🔐 Login          | Glassmorphism card + animated orbs background |
| 📊 Dashboard      | Real-time stats, recent docs, quick actions   |
| 📂 Dokumen        | Search + filter, status badges, pagination    |
| 📤 Upload         | Drag & drop file upload                       |
| ⏳ Approval Queue | Approve/reject dengan catatan                 |
| 👥 User Mgmt      | Admin panel untuk kelola user                 |
| 🛡️ Audit Logs     | Log semua aktivitas sistem                    |

---

## 🛠️ Tech Stack

| Layer         | Teknologi                                                                  |
| ------------- | -------------------------------------------------------------------------- |
| **Backend**   | PHP 8.3 — Enums, Readonly Classes, Match Expression, Constructor Promotion |
| **Framework** | CakePHP 5.x "Strawberry"                                                   |
| **Database**  | MySQL 8.0 via MAMP                                                         |
| **Frontend**  | CakePHP View Templates                                                     |
| **CSS**       | Tailwind CSS v3 (CDN) — glassmorphism + dark theme                         |
| **JS**        | Alpine.js v3 (CDN) + Lucide Icons                                          |
| **Auth**      | cakephp/authentication plugin                                              |
| **Migration** | cakephp/migrations plugin                                                  |

---

## 🚀 Instalasi & Setup (macOS + MAMP)

### Prerequisites

- macOS (Sonoma / Ventura / Monterey)
- MAMP atau MAMP Pro — https://mamp.info
- Homebrew — https://brew.sh
- PHP 8.3 via MAMP
- Composer 2.x
- Node.js (optional, untuk Tailwind CLI)

---

### Step 1: Install MAMP & Setup PHP 8.3

1. Download & install MAMP dari https://www.mamp.info/en/downloads/
2. Buka MAMP → klik **Start Servers**
3. Verifikasi di http://localhost:8888/MAMP/

Tambahkan PHP MAMP ke PATH:

```bash
# Cek versi PHP yang tersedia
ls /Applications/MAMP/bin/php/

# Tambahkan ke ~/.zshrc (ganti php8.3.x dengan versi aktual)
echo 'export PATH="/Applications/MAMP/bin/php/php8.3.x/bin:$PATH"' >> ~/.zshrc
echo 'export PATH="/Applications/MAMP/Library/bin:$PATH"' >> ~/.zshrc
source ~/.zshrc

# Verifikasi
php -v       # Harus tampil PHP 8.3.x
mysql --version
```

### Step 2: Install Composer

```bash
brew install composer
composer --version  # Composer version 2.x.x
```

### Step 3: Setup Database

Buka http://localhost:8888/phpMyAdmin/ lalu:

1. Klik **New** → masukkan nama: `dms_db` → collation: `utf8mb4_unicode_ci` → **Create**
2. Tab **User accounts** → **Add user account**:
    - Username: `dms_user`
    - Host: `localhost`
    - Password: `dms_password_2026`
    - ✅ Grant all privileges on database `dms_db`

### Step 4: Install CakePHP Project

```bash
# Pindah ke folder htdocs MAMP
cd /Applications/MAMP/htdocs

# Buat project CakePHP 5
composer create-project --prefer-dist cakephp/app:^5.0 dms-app

cd dms-app

# Install plugin authentication & migrations
composer require cakephp/authentication
composer require cakephp/migrations
```

### Step 5: Konfigurasi Database

Edit `config/app_local.php`:

```php
'Datasources' => [
    'default' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'username' => 'dms_user',
        'password' => 'dms_password_2026',
        'database' => 'dms_db',
    ],
],
```

### Step 6: Set Folder Permissions

```bash
chmod -R 775 /Applications/MAMP/htdocs/dms-app/tmp
chmod -R 775 /Applications/MAMP/htdocs/dms-app/logs
chmod -R 775 /Applications/MAMP/htdocs/dms-app/webroot
mkdir -p /Applications/MAMP/htdocs/dms-app/uploads/documents
chmod -R 775 /Applications/MAMP/htdocs/dms-app/uploads
```

### Step 7: Copy File Project

Copy semua file dari panduan ini ke lokasi yang tepat:

```
dms-app/
├── src/
│   ├── Application.php              ← Replace file asli!
│   ├── Controller/
│   │   ├── AppController.php
│   │   ├── UsersController.php
│   │   ├── DashboardController.php
│   │   ├── DocumentsController.php
│   │   ├── DocumentApprovalsController.php
│   │   └── AuditLogsController.php
│   ├── Model/
│   │   ├── Entity/
│   │   │   ├── User.php
│   │   │   └── Document.php
│   │   └── Table/
│   │       ├── UsersTable.php
│   │       ├── DocumentsTable.php
│   │       ├── DocumentVersionsTable.php
│   │       ├── DocumentApprovalsTable.php
│   │       └── AuditLogsTable.php
│   ├── Service/
│   │   ├── ApprovalService.php
│   │   ├── AuditService.php
│   │   └── DocumentUploadService.php
│   ├── Dto/
│   │   └── FileMetadata.php
│   └── Enum/
│       ├── DocumentStatus.php
│       └── UserRole.php
├── templates/
│   ├── layout/
│   │   └── default.php
│   ├── Users/
│   │   ├── login.php
│   │   ├── index.php
│   │   ├── add.php
│   │   └── edit.php
│   ├── Dashboard/
│   │   └── index.php
│   ├── Documents/
│   │   ├── index.php
│   │   ├── view.php
│   │   ├── add.php
│   │   └── edit.php
│   ├── DocumentApprovals/
│   │   └── my_queue.php
│   ├── AuditLogs/
│   │   └── index.php
│   └── element/
│       └── flash/
│           ├── success.php
│           └── error.php
└── config/
    ├── routes.php                   ← Replace!
    └── Migrations/
        ├── XXXXXXXX_CreateUsersTable.php
        ├── XXXXXXXX_CreateDocumentsTable.php
        ├── XXXXXXXX_CreateDocumentVersionsTable.php
        ├── XXXXXXXX_CreateDocumentApprovalsTable.php
        └── XXXXXXXX_CreateAuditLogsTable.php
```

### Step 8: Migration & Seed

```bash
cd /Applications/MAMP/htdocs/dms-app

# Jalankan migration (buat semua tabel)
bin/cake migrations migrate

# Buat seeder
bin/cake migrations seed --create UsersSeeder

# Edit file config/Seeds/UsersSeeder.php (copy dari panduan)
# Lalu jalankan:
bin/cake migrations seed --seed UsersSeeder
```

### Step 9: Jalankan Aplikasi

```bash
# Opsi 1: Built-in server CakePHP
cd /Applications/MAMP/htdocs/dms-app
bin/cake server -p 8765

# Buka: http://localhost:8765

# Opsi 2: Via MAMP Apache
# Buka: http://localhost:8888/dms-app/webroot/
```

---

## 👤 Akun Demo

| Email              | Password    | Role     | Akses                |
| ------------------ | ----------- | -------- | -------------------- |
| admin@dms.local    | admin123    | Admin    | Full access          |
| owner@dms.local    | owner123    | Owner    | Upload & submit      |
| reviewer@dms.local | reviewer123 | Reviewer | Review Level 1       |
| approver@dms.local | approver123 | Approver | Final approval       |
| viewer@dms.local   | viewer123   | Viewer   | Lihat published docs |

---

## 🔄 Workflow Approval

```
Owner: Upload Draft
    ↓ Submit (pilih Reviewer + Approver)
Reviewer: Check Content → Approve/Reject
    ↓ (jika approved)
Approver: Final Sign → Approve/Reject
    ↓ (jika approved)
Status: PUBLISHED ✅
```

Jika di-reject di tahap manapun → status menjadi **Rejected** dan Owner bisa revisi dan resubmit.

---

## 🏗️ Arsitektur

### PHP 8.3 Modern Features

```php
// 1. Enums (DocumentStatus.php)
enum DocumentStatus: string {
    case Draft = 'draft';
    case Published = 'published';
    // ...
}

// 2. Readonly Classes — DTO (FileMetadata.php)
readonly class FileMetadata {
    public function __construct(
        public readonly string $checksum,
        public readonly int $size,
        // ...
    ) {}
}

// 3. Match Expression (ApprovalService.php)
$newStatus = match($action) {
    'approved' => DocumentStatus::Published->value,
    'rejected' => DocumentStatus::Rejected->value,
    default => DocumentStatus::Draft->value,
};

// 4. Constructor Promotion (Services)
class AuditService {
    public function __construct(
        private readonly string $tableName = 'AuditLogs'
    ) {}
}
```

### RBAC (Role-Based Access Control)

| Role     | Upload | Review | Approve | Manage Users | Audit |
| -------- | ------ | ------ | ------- | ------------ | ----- |
| Admin    | ✅     | ✅     | ✅      | ✅           | ✅    |
| Owner    | ✅     | ❌     | ❌      | ❌           | ❌    |
| Reviewer | ❌     | ✅     | ❌      | ❌           | ❌    |
| Approver | ❌     | ❌     | ✅      | ❌           | ❌    |
| Viewer   | ❌     | ❌     | ❌      | ❌           | ❌    |

### Database Schema

```sql
users               -- RBAC & profile data
documents           -- Main metadata + status enum
document_versions   -- File path + SHA-256 checksum
document_approvals  -- Sequential (seq 1=reviewer, seq 2=approver)
audit_logs          -- Immutable activity log
```

---

## 🎨 Design System — Gen-Z Theme

### Color Palette

| Variable        | Value     | Penggunaan             |
| --------------- | --------- | ---------------------- |
| `--neon-cyan`   | `#00f5ff` | Primary, active states |
| `--neon-pink`   | `#ff006e` | Danger, admin badges   |
| `--neon-lime`   | `#b5ff00` | Success, approve       |
| `--neon-purple` | `#8b5cf6` | Under approval state   |
| `--bg-base`     | `#050508` | Background utama       |

### Typography

- **Display**: Syne (700, 800) — heading & brand
- **Body**: Space Grotesk (400, 500, 600, 700) — teks umum
- **Mono**: JetBrains Mono (400, 500) — kode, ID, badge

### Components

- **Glass cards**: backdrop-filter blur + rgba backgrounds
- **Neon glow**: box-shadow dengan warna neon
- **Status badges**: pill shape dengan warna sesuai status
- **Animated bg**: radial gradients + CSS animations

---

## 📁 Struktur Direktori

```
dms-app/
├── src/                    # PHP source code
│   ├── Application.php     # App bootstrap + auth config
│   ├── Controller/         # Request handlers
│   ├── Model/
│   │   ├── Entity/         # Data objects
│   │   └── Table/          # DB interactions (ORM)
│   ├── Service/            # Business logic layer
│   ├── Dto/                # Readonly data transfer objects
│   └── Enum/               # PHP 8.1+ enums
├── templates/              # View templates (HTML)
│   ├── layout/             # Base layout
│   ├── element/            # Reusable components
│   └── [Controller]/       # Per-controller views
├── config/
│   ├── app.php             # App configuration
│   ├── app_local.php       # Local/DB config (gitignored)
│   ├── routes.php          # URL routing
│   ├── Migrations/         # DB migration files
│   └── Seeds/              # DB seed files
├── uploads/
│   └── documents/          # Uploaded files (outside webroot!)
└── webroot/                # Public web root
```

---

## 🔒 Security Features

1. **Password Hashing**: Argon2i via CakePHP's DefaultPasswordHasher
2. **CSRF Protection**: Built-in CakePHP middleware
3. **File Storage**: Upload disimpan di `uploads/` (di luar webroot)
4. **SHA-256 Checksum**: Integrity verification untuk setiap file
5. **Audit Logging**: Setiap aksi dicatat dengan IP + User Agent
6. **RBAC**: Role-based access di setiap controller method
7. **Strict Types**: `declare(strict_types=1)` di semua file PHP

---

## 🐛 Troubleshooting

### Error: "Authentication plugin not found"

```bash
composer require cakephp/authentication
```

### Error: "Connection refused" (Database)

- Pastikan MAMP running dan MySQL aktif
- Cek port di config (default MAMP: 3306)
- Pastikan `host` di app_local.php adalah `127.0.0.1` bukan `localhost`

### Error: "tmp folder not writable"

```bash
chmod -R 777 /Applications/MAMP/htdocs/dms-app/tmp
chmod -R 777 /Applications/MAMP/htdocs/dms-app/logs
```

### Error: Migration "Table already exists"

```bash
bin/cake migrations rollback
bin/cake migrations migrate
```

### Halaman kosong / 500 error

```bash
# Lihat log error
tail -f /Applications/MAMP/htdocs/dms-app/logs/error.log

# Atau aktifkan debug mode di config/app_local.php
'debug' => true,
```

### Sidebar tidak muncul di mobile

Pastikan Alpine.js ter-load dengan benar. Cek console browser untuk error JS.

---

## 📈 Pengembangan Lebih Lanjut

Ide fitur tambahan yang bisa diimplementasi:

- [ ] **Notifikasi Email** — kirim email saat ada approval baru
- [ ] **File Preview** — preview PDF langsung di browser
- [ ] **Bulk Actions** — approve multiple dokumen sekaligus
- [ ] **Document Template** — template standar untuk tiap kategori
- [ ] **Version Compare** — bandingkan dua versi dokumen
- [ ] **API REST** — endpoint untuk integrasi dengan sistem lain
- [ ] **OAuth/SSO** — login dengan Google/Microsoft
- [ ] **Redis Cache** — caching untuk performa lebih baik
- [ ] **S3 Storage** — simpan file di AWS S3
- [ ] **2FA** — two-factor authentication untuk admin

---

## 👨‍💻 Dibuat Dengan

- PHP 8.3 Modern Features (Enums, Readonly Classes, Match)
- CakePHP 5.x Framework
- MySQL 8.0 via MAMP
- Tailwind CSS (glassmorphism + dark theme)
- Alpine.js (reactivity)
- Lucide Icons
- Google Fonts (Syne + Space Grotesk + JetBrains Mono)

---

## 📄 License

MIT License — bebas digunakan untuk keperluan komersial maupun personal.

---

_Built with 💙 for Modern Document Management — 2026_
