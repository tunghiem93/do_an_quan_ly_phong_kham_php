<?php
class NguoiThanService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả người thân (join với bệnh nhân và tài khoản để lấy tên)
    public function getAllNguoiThan() {
        $sql = "SELECT nt.*, bn.ma_so_benh_an, tk.ho_va_ten AS ten_nguoi_than, tk.ten_dang_nhap, bn.id AS benh_nhan_id
                FROM nguoi_than nt
                JOIN benh_nhan bn ON nt.benh_nhan_id = bn.id
                JOIN tai_khoan tk ON nt.tai_khoan_id = tk.id
                ORDER BY nt.id DESC";
        $result = $this->conn->query($sql);
        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    // Lấy người thân theo ID
    public function getNguoiThanById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nguoi_than WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm người thân
    public function createNguoiThan($data) {
        $stmt = $this->conn->prepare("INSERT INTO nguoi_than (benh_nhan_id, tai_khoan_id, moi_quan_he) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $data['benh_nhan_id'], $data['tai_khoan_id'], $data['moi_quan_he']);
        return $stmt->execute();
    }

    // Sửa người thân
    public function updateNguoiThan($id, $data) {
        $stmt = $this->conn->prepare("UPDATE nguoi_than SET benh_nhan_id = ?, tai_khoan_id = ?, moi_quan_he = ? WHERE id = ?");
        $stmt->bind_param("iisi", $data['benh_nhan_id'], $data['tai_khoan_id'], $data['moi_quan_he'], $id);
        return $stmt->execute();
    }

    // Xóa người thân
    public function deleteNguoiThan($id) {
        $stmt = $this->conn->prepare("DELETE FROM nguoi_than WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}