<?php
declare(strict_types=1);

namespace App\Service;

use App\Dto\FileMetadata;
use Psr\Http\Message\UploadedFileInterface;

class DocumentUploadService
{
    private string $uploadPath;

    public function __construct()
    {
        $this->uploadPath = ROOT . DS . 'uploads' . DS . 'documents' . DS;
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0775, true);
        }
    }

    public function processUpload(UploadedFileInterface $file): FileMetadata
    {
        $originalName = $file->getClientFilename();
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $storedName = uniqid('doc_', true) . '.' . $extension;
        $path = $this->uploadPath . $storedName;

        $file->moveTo($path);

        $checksum = hash_file('sha256', $path);

        return new FileMetadata(
            originalName: $originalName,
            storedName: $storedName,
            path: $path,
            checksum: $checksum,
            size: (int) $file->getSize(),
            mimeType: $file->getClientMediaType() ?? 'application/octet-stream',
            extension: strtolower($extension),
            uploadedAt: date('Y-m-d H:i:s'),
        );
    }

    public function validateFile(UploadedFileInterface $file): array
    {
        $errors = [];
        $allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'png', 'jpg'];
        $maxSize = 10 * 1024 * 1024;

        $extension = strtolower(pathinfo($file->getClientFilename(), PATHINFO_EXTENSION));

        if (!in_array($extension, $allowedTypes)) {
            $errors[] = "Tipe file '{$extension}' tidak diizinkan.";
        }

        if ($file->getSize() > $maxSize) {
            $errors[] = "File melebihi batas maksimum 10MB.";
        }

        if ($file->getError() !== UPLOAD_ERR_OK) {
            $errors[] = "Terjadi error saat upload file.";
        }

        return $errors;
    }

    public function deleteFile(string $path): bool
    {
        if (file_exists($path)) {
            return unlink($path);
        }
        return false;
    }
}
