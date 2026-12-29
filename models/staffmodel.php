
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
public function login($identifier, $password) {
        $sql = "SELECT * FROM tbl_staffs_a215513 
                WHERE (fld_staff_email = :identifier OR fld_staff_num = :identifier) 
                  AND fld_staff_password = :password 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':identifier', $identifier, PDO::PARAM_STR);
        $stmt->bindValue(':password', md5($password), PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

  public function create($data) {
    $sql = "INSERT INTO tbl_staffs_a215513
            (fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email, fld_staff_password, fld_staff_role)
            VALUES (:staff_num, :staff_name, :staff_phone, :staff_email, :staff_password, :staff_role)";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':staff_num', $data['staff_num'] ?? '', PDO::PARAM_STR);
    $stmt->bindValue(':staff_name', $data['staff_name'] ?? '', PDO::PARAM_STR);
    $stmt->bindValue(':staff_phone', $data['staff_phone'] ?? '', PDO::PARAM_STR);
    $stmt->bindValue(':staff_email', $data['staff_email'] ?? '', PDO::PARAM_STR);
    $stmt->bindValue(':staff_password', md5($data['staff_password'] ?? ''), PDO::PARAM_STR);
    $stmt->bindValue(':staff_role', $data['staff_role'] ?? 'Normal Staff', PDO::PARAM_STR);
    return $stmt->execute();
}

public function update($data) {
    if (!empty($data['staff_password'])) {
        $sql = "UPDATE tbl_staffs_a215513
                SET fld_staff_num = :staff_num,
                    fld_staff_name = :staff_name,
                    fld_staff_phone = :staff_phone,
                    fld_staff_email = :staff_email,
                    fld_staff_password = :staff_password,
                    fld_staff_role = :staff_role
                WHERE fld_staff_num = :original_staff_num";
    } else {
        $sql = "UPDATE tbl_staffs_a215513
                SET fld_staff_num = :staff_num,
                    fld_staff_name = :staff_name,
                    fld_staff_phone = :staff_phone,
                    fld_staff_email = :staff_email,
                    fld_staff_role = :staff_role
                WHERE fld_staff_num = :original_staff_num";
    }

    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':staff_num', $data['staff_num'] ?? '', PDO::PARAM_STR);
    $stmt->bindValue(':staff_name', $data['staff_name'] ?? '', PDO::PARAM_STR);
    $stmt->bindValue(':staff_phone', $data['staff_phone'] ?? '', PDO::PARAM_STR);
    $stmt->bindValue(':staff_email', $data['staff_email'] ?? '', PDO::PARAM_STR);
    $stmt->bindValue(':staff_role', $data['staff_role'] ?? 'Normal Staff', PDO::PARAM_STR);
    if (!empty($data['staff_password'])) {
        $stmt->bindValue(':staff_password', md5($data['staff_password']), PDO::PARAM_STR);
    }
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