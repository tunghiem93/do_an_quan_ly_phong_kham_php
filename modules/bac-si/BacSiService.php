<?php
class BacSiService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả bác sỹ (join với tài khoản và khoa để lấy tên)
    public function getAllBacSi() {
        $sql = "SELECT bs.*, tk.ho_va_ten AS ten_bac_si, tk.ten_dang_nhap, k.ten_khoa
                FROM bac_si bs
                JOIN tai_khoan tk ON bs.tai_khoan_id = tk.id
                JOIN khoa k ON bs.khoa_id = k.id
                ORDER BY bs.id DESC";
        $result = $this->conn->query($sql);
        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    // Lấy bác sỹ theo ID
    public function getBacSiById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM bac_si WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm bác sỹ
    public function createBacSi($data) {
        $stmt = $this->conn->prepare("INSERT INTO bac_si (tai_khoan_id, khoa_id, chuc_vu) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $data['tai_khoan_id'], $data['khoa_id'], $data['chuc_vu']);
        return $stmt->execute();
    }

    // Sửa bác sỹ
    public function updateBacSi($id, $data) {
        $stmt = $this->conn->prepare("UPDATE bac_si SET tai_khoan_id = ?, khoa_id = ?, chuc_vu = ? WHERE id = ?");
        $stmt->bind_param("iisi", $data['tai_khoan_id'], $data['khoa_id'], $data['chuc_vu'], $id);
        return $stmt->execute();
    }

    // Xóa bác sỹ
    public function deleteBacSi($id) {
        $stmt = $this->conn->prepare("DELETE FROM bac_si WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}