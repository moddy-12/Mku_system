<?php
// Document upload handler
// Secure file upload with validation

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

class DocumentUpload {
    private $upload_dir;
    private $allowed_extensions;
    private $max_file_size;

    public function __construct() {
        $this->upload_dir = UPLOAD_DIR;
        $this->allowed_extensions = ALLOWED_EXTENSIONS;
        $this->max_file_size = MAX_FILE_SIZE;

        // Create upload directory if it doesn't exist
        if (!is_dir($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
    }

    /**
     * Validate file before upload
     */
    public function validateFile($file) {
        // Check if file exists in $_FILES
        if (!isset($file['tmp_name'])) {
            return ['success' => false, 'message' => 'No file provided'];
        }

        // Check file size
        if ($file['size'] > $this->max_file_size) {
            return ['success' => false, 'message' => 'File size exceeds ' . (MAX_FILE_SIZE / (1024 * 1024)) . 'MB limit'];
        }

        // Check file extension
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $this->allowed_extensions)) {
            return ['success' => false, 'message' => 'File type not allowed. Allowed: ' . implode(', ', $this->allowed_extensions)];
        }

        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed_mimes = [
            'image/jpeg',
            'image/png',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];

        if (!in_array($mime_type, $allowed_mimes)) {
            return ['success' => false, 'message' => 'Invalid file type'];
        }

        return ['success' => true];
    }

    /**
     * Upload file and return filename
     */
    public function uploadFile($file, $prefix = '') {
        // Validate file
        $validation = $this->validateFile($file);
        if (!$validation['success']) {
            return $validation;
        }

        // Generate unique filename
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = $prefix . '_' . uniqid() . '.' . $file_extension;
        $filepath = $this->upload_dir . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
        } else {
            return ['success' => false, 'message' => 'Failed to upload file'];
        }
    }

    /**
     * Delete file
     */
    public function deleteFile($filename) {
        $filepath = $this->upload_dir . $filename;
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return false;
    }

    /**
     * Get file path for download
     */
    public function getFilePath($filename) {
        $filepath = $this->upload_dir . $filename;
        if (file_exists($filepath)) {
            return $filepath;
        }
        return false;
    }
}
?>