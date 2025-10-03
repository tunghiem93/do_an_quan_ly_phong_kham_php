<?php
class ThuocService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả thuốc
    public function getAllThuoc() {
        $result = $this->conn->query("SELECT * FROM thuoc ORDER BY id DESC");
        $thuocList = [];
        while ($row = $result->fetch_assoc()) {
            $thuocList[] = $row;
        }
        return $thuocList;
    }

    // Lấy thuốc theo ID
    public function getThuocById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM thuoc WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm thuốc mới
    public function createThuoc($data) {
        $stmt = $this->conn->prepare("INSERT INTO thuoc (ten_thuoc, mo_ta, cach_dung) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $data['ten_thuoc'], $data['mo_ta'], $data['cach_dung']);
        return $stmt->execute();
    }

    // Sửa thuốc
    public function updateThuoc($id, $data) {
        $stmt = $this->conn->prepare("UPDATE thuoc SET ten_thuoc = ?, mo_ta = ?, cach_dung = ? WHERE id = ?");
        $stmt->bind_param("sssi", $data['ten_thuoc'], $data['mo_ta'], $data['cach_dung'], $id);
        return $stmt->execute();
    }

    // Xóa thuốc
    public function deleteThuoc($id) {
        $stmt = $this->conn->prepare("DELETE FROM thuoc WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}