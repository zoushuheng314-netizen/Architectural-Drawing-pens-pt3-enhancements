<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

  
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

  
    private function requireAdmin() {
        $role = $_SESSION['user']['staff_role'] ?? '';
        if ($role !== 'Admin') {
            http_response_code(403);
            $this->flash('Access Denied: You do not have permission to perform this action.', 'danger');
            $this->index();
            exit;
        }
    }

 
    private function handleImageUpload($fileInputName = 'product_image_file') {
        if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES[$fileInputName];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Image upload failed. Error code: ' . $file['error']);
        }

      
        $maxSize = 2 * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            throw new Exception('Image size must be 2MB or less.');
        }

       
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($ext, $allowedExtensions, true) || !in_array($mimeType, $allowedMimeTypes, true)) {
            throw new Exception('Invalid image type. Only JPG, JPEG, PNG, GIF, and WEBP are allowed.');
        }

        $uploadDir = 'images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

      
        $newFilename = uniqid('prod_', true) . '.' . $ext;
        $destination = $uploadDir . $newFilename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception('Failed to save uploaded image to server.');
        }

        return $newFilename;
    }

    public function index() {
        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }

    public function save() {
        $this->requireAdmin();
        $data = $_POST;

        try {
            $uploadedImage = $this->handleImageUpload('product_image_file');
            $data['product_image'] = $uploadedImage ?? '';
            $this->model->create($data);
            $this->flash('Product created successfully.', 'success');
        } catch (Exception $e) {
            $this->flash($e->getMessage(), 'danger');
        }

        $this->index();
    }

    public function edit($id) {
        $this->requireAdmin();
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        $this->requireAdmin();
        $data = $_POST;
        $existingImage = $data['existing_image'] ?? '';

        try {
            $uploadedImage = $this->handleImageUpload('product_image_file');
         
            $data['product_image'] = ($uploadedImage !== null) ? $uploadedImage : $existingImage;
            $this->model->update($data);
            $this->flash('Product updated successfully.', 'success');
        } catch (Exception $e) {
            $this->flash($e->getMessage(), 'danger');
        }

        $this->index();
    }

    public function delete($id) {
        $this->requireAdmin();
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }
}
?>