
<?php

class staffcontroller extends Controller {
    private $staffModel;

    public function __construct() {
        $this->staffModel = $this->model("staffmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (($_SESSION['user']['staff_role'] ?? '') !== 'Admin') {
            http_response_code(403);
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;">
                    <h2 style="color:#dc3545;">403 - Access Denied</h2>
                    <p>You do not have permission to access the Staffs page.</p>
                    <a href="' . BASE_URL . '">Back to Home</a>
                 </div>');
        }
        $this->staffModel = $this->model("staffmodel");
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

        $this->view("staffs", [
            "staffs" => $this->staffModel->readAll(),
            "flash" => $flash
        ]);
    }

    public function save() {
        $data = $_POST;
        $this->staffModel->create($data);
        $this->flash('Staff created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $staff = $this->staffModel->readById($id);
        if (!$staff) {
            exit;
        }
        $this->view("staffs", [
            "astaff" => $staff,
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->staffModel->update($data);
        $this->flash('Staff updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $staff = $this->staffModel->readById($id);
        if (!$staff) {
            exit;
        }
        $this->staffModel->delete($id);
        $this->flash('Staff deleted successfully.', 'danger');
        $this->index();
    }
}
?>