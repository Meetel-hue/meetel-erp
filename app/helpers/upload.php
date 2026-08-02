<?php

namespace App\Helpers;

class Upload
{
    private const ALLOWED = ['jpg', 'jpeg', 'png', 'pdf', 'mp3', 'wav', 'webm', 'ogg', 'doc', 'docx'];

    /**
     * Move an uploaded file into public/uploads/{subfolder} and return its relative path, or null if no file.
     */
    public static function handle(string $fieldName, string $subfolder): ?string
    {
        if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES[$fieldName];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $config = require __DIR__ . '/../config/app.php';
        if ($file['size'] > $config['max_upload_size']) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED, true)) {
            return null;
        }

        $targetDir = rtrim($config['upload_path'], '/') . '/' . $subfolder;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $filename = uniqid($subfolder . '_', true) . '.' . $ext;
        $target = $targetDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return null;
        }

        return $subfolder . '/' . $filename;
    }
}
