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
        $this->model->create($data);
        $this->flash('Product created successfully.', 'success');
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
        $this->model->update($data);
        $this->flash('Product updated successfully.', 'success');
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