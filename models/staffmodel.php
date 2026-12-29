
<?php

class staffmodel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $sql = "SELECT * FROM tbl_staffs_a215513 ORDER BY fld_staff_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $sql = "SELECT * FROM tbl_staffs_a215513 WHERE fld_staff_num = :staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_staffs_a215513
                (fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email)
                VALUES (:staff_num, :staff_name, :staff_phone, :staff_email)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $data['staff_num'] ?? '', PDO::PARAM_STR);
        $stmt->bindValue(':staff_name', $data['staff_name'] ?? '', PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone', $data['staff_phone'] ?? '', PDO::PARAM_STR);
        $stmt->bindValue(':staff_email', $data['staff_email'] ?? '', PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function update($data) {
        $sql = "UPDATE tbl_staffs_a215513
                SET fld_staff_num = :staff_num,
                    fld_staff_name = :staff_name,
                    fld_staff_phone = :staff_phone,
                    fld_staff_email = :staff_email
                WHERE fld_staff_num = :original_staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $data['staff_num'] ?? '', PDO::PARAM_STR);
        $stmt->bindValue(':staff_name', $data['staff_name'] ?? '', PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone', $data['staff_phone'] ?? '', PDO::PARAM_STR);
        $stmt->bindValue(':staff_email', $data['staff_email'] ?? '', PDO::PARAM_STR);
        $stmt->bindValue(':original_staff_num', $data['original_staff_num'] ?? ($data['staff_num'] ?? ''), PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM tbl_staffs_a215513 WHERE fld_staff_num = :staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }
}