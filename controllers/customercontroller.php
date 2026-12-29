<?php

class customercontroller extends Controller {
    private $customerModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->requireAdmin();
        $this->customerModel = $this->model("customermodel");
    }

    // RBAC 检查：只有 Admin 能访问 Customers 模块
    private function requireAdmin() {
        $role = $_SESSION['user']['staff_role'] ?? '';
        if ($role !== 'Admin') {
            http_response_code(403);
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;">
                    <h2 style="color:#dc3545;">403 - Access Denied</h2>
                    <p>You do not have permission to access the Customers page.</p>
                    <a href="' . BASE_URL . '">Back to Home</a>
                 </div>');
        }
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("customers", [
            "customers" => $this->customerModel->readAll(),
            "flash" => $flash
        ]);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $this->customerModel->create($data);
            $this->flash('Customer created successfully.', 'success');
        }
        $this->index();
    }

    public function edit($id) {
        $customer = $this->customerModel->readById($id);
        if (!$customer) {
            exit;
        }
        $this->view("customers", [
            "acustomer" => $customer,
            "customers" => $this->customerModel->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->customerModel->update($data);
        $this->flash('Customer updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $customer = $this->customerModel->readById($id);
        if (!$customer) {
            exit;
        }
        $this->customerModel->delete($id);
        $this->flash('Customer deleted successfully.', 'danger');
        $this->index();
    }
}
?>