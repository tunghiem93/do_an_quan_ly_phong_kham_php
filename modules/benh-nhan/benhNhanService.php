<?php
class BenhNhanService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả bệnh nhân (join với tài khoản để lấy tên)
    public function getAllBenhNhan() {
        $sql = "SELECT bn.*, tk.ho_va_ten AS ten_benh_nhan, tk.ten_dang_nhap
                FROM benh_nhan bn
                JOIN tai_khoan tk ON bn.tai_khoan_id = tk.id
                ORDER BY bn.id DESC";
        $result = $this->conn->query($sql);
        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    // Lấy bệnh nhân theo ID
    public function getBenhNhanById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM benh_nhan WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm bệnh nhân
    public function createBenhNhan($data) {
        $stmt = $this->conn->prepare("INSERT INTO benh_nhan (tai_khoan_id, ma_so_benh_an) VALUES (?, ?)");
        $stmt->bind_param("is", $data['tai_khoan_id'], $data['ma_so_benh_an']);
        return $stmt->execute();
    }

    // Sửa bệnh nhân
    public function updateBenhNhan($id, $data) {
        $stmt = $this->conn->prepare("UPDATE benh_nhan SET tai_khoan_id = ?, ma_so_benh_an = ? WHERE id = ?");
        $stmt->bind_param("isi", $data['tai_khoan_id'], $data['ma_so_benh_an'], $id);
        return $stmt->execute();
    }

    // Xóa bệnh nhân
    public function deleteBenhNhan($id) {
        $stmt = $this->conn->prepare("DELETE FROM benh_nhan WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}