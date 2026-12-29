<?php

class customercontroller extends Controller {
    private $customerModel;

    public function __construct() {
        $this->customerModel = $this->model("customermodel");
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