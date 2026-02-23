<?php
declare(strict_types=1);

namespace App\Dto;

readonly class FileMetadata
{
    public function __construct(
        public readonly string $originalName,
        public readonly string $storedName,
        public readonly string $path,
        public readonly string $checksum,
        public readonly int $size,
        public readonly string $mimeType,
        public readonly string $extension,
        public readonly string $uploadedAt,
    ) {}

    public function formattedSize(): string
    {
        return match(true) {
            $this->size >= 1048576 => round($this->size / 1048576, 2) . ' MB',
            $this->size >= 1024 => round($this->size / 1024, 2) . ' KB',
            default => $this->size . ' bytes',
        };
    }

    public function toArray(): array
    {
        return [
            'original_name' => $this->originalName,
            'stored_name' => $this->storedName,
            'path' => $this->path,
            'checksum' => $this->checksum,
            'size' => $this->size,
            'mime_type' => $this->mimeType,
            'extension' => $this->extension,
            'uploaded_at' => $this->uploadedAt,
        ];
    }
}
