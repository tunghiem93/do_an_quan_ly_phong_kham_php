<?php
class KhoaService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả khoa
    public function getAllKhoa() {
        $result = $this->conn->query("SELECT * FROM khoa ORDER BY id DESC");
        $khoaList = [];
        while ($row = $result->fetch_assoc()) {
            $khoaList[] = $row;
        }
        return $khoaList;
    }

    // Lấy khoa theo ID
    public function getKhoaById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM khoa WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm khoa mới
    public function createKhoa($data) {
        $stmt = $this->conn->prepare("INSERT INTO khoa (ten_khoa, mo_ta) VALUES (?, ?)");
        $stmt->bind_param("ss", $data['ten_khoa'], $data['mo_ta']);
        return $stmt->execute();
    }

    // Sửa khoa
    public function updateKhoa($id, $data) {
        $stmt = $this->conn->prepare("UPDATE khoa SET ten_khoa = ?, mo_ta = ? WHERE id = ?");
        $stmt->bind_param("ssi", $data['ten_khoa'], $data['mo_ta'], $id);
        return $stmt->execute();
    }

    // Xóa khoa
    public function deleteKhoa($id) {
        $stmt = $this->conn->prepare("DELETE FROM khoa WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}