<?php
class NhanVienYTeService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả nhân viên y tế (join với tài khoản và khoa để lấy tên)
    public function getAllNhanVienYTe() {
        $sql = "SELECT nvyt.*, tk.ho_va_ten AS ten_nhan_vien, tk.ten_dang_nhap, k.ten_khoa
                FROM nhan_vien_y_te nvyt
                JOIN tai_khoan tk ON nvyt.tai_khoan_id = tk.id
                JOIN khoa k ON nvyt.khoa_id = k.id
                ORDER BY nvyt.id DESC";
        $result = $this->conn->query($sql);
        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    // Lấy nhân viên y tế theo ID
    public function getNhanVienYTeById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nhan_vien_y_te WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm nhân viên y tế
    public function createNhanVienYTe($data) {
        $stmt = $this->conn->prepare("INSERT INTO nhan_vien_y_te (tai_khoan_id, khoa_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $data['tai_khoan_id'], $data['khoa_id']);
        return $stmt->execute();
    }

    // Sửa nhân viên y tế
    public function updateNhanVienYTe($id, $data) {
        $stmt = $this->conn->prepare("UPDATE nhan_vien_y_te SET tai_khoan_id = ?, khoa_id = ? WHERE id = ?");
        $stmt->bind_param("iii", $data['tai_khoan_id'], $data['khoa_id'], $id);
        return $stmt->execute();
    }

    // Xóa nhân viên y tế
    public function deleteNhanVienYTe($id) {
        $stmt = $this->conn->prepare("DELETE FROM nhan_vien_y_te WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}