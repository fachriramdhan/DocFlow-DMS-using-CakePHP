<?php
declare(strict_types=1);

namespace App\Enum;

enum DocumentStatus: string
{
    case Draft = 'draft';
    case UnderReview = 'under_review';
    case UnderApproval = 'under_approval';
    case Published = 'published';
    case Rejected = 'rejected';
    case Archived = 'archived';

    public function label(): string
    {
        return match($this) {
            self::Draft => 'Draft',
            self::UnderReview => 'Under Review',
            self::UnderApproval => 'Under Approval',
            self::Published => 'Published',
            self::Rejected => 'Rejected',
            self::Archived => 'Archived',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::Draft => 'badge-draft',
            self::UnderReview => 'badge-review',
            self::UnderApproval => 'badge-approval',
            self::Published => 'badge-published',
            self::Rejected => 'badge-rejected',
            self::Archived => 'badge-archived',
        };
    }

    public function emoji(): string
    {
        return match($this) {
            self::Draft => '✏️',
            self::UnderReview => '🔍',
            self::UnderApproval => '⏳',
            self::Published => '✅',
            self::Rejected => '❌',
            self::Archived => '📦',
        };
    }
}
