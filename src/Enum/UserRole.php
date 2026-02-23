<?php
declare(strict_types=1);

namespace App\Enum;

enum UserRole: string
{
    case Admin = 'admin';
    case Owner = 'owner';
    case Reviewer = 'reviewer';
    case Approver = 'approver';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match($this) {
            self::Admin => 'Administrator',
            self::Owner => 'Document Owner',
            self::Reviewer => 'Reviewer',
            self::Approver => 'Approver',
            self::Viewer => 'Viewer',
        };
    }

    public function canUpload(): bool
    {
        return in_array($this, [self::Admin, self::Owner]);
    }

    public function canReview(): bool
    {
        return in_array($this, [self::Admin, self::Reviewer]);
    }

    public function canApprove(): bool
    {
        return in_array($this, [self::Admin, self::Approver]);
    }

    public function canManageUsers(): bool
    {
        return $this === self::Admin;
    }
}
