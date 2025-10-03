<?php
class TienTrinhDieuTriService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả tiến trình điều trị (join hồ sơ bệnh án & người cập nhật để lấy tên)
    public function getAllTienTrinhDieuTri() {
        $sql = "SELECT tt.*, hsba.id AS ho_so_benh_an_id, bn.ma_so_benh_an, tk_bn.ho_va_ten AS ten_benh_nhan, tk_capnhat.ho_va_ten AS ten_nguoi_cap_nhat
                FROM tien_trinh_dieu_tri tt
                JOIN ho_so_benh_an hsba ON tt.ho_so_benh_an_id = hsba.id
                JOIN benh_nhan bn ON hsba.benh_nhan_id = bn.id
                JOIN tai_khoan tk_bn ON bn.tai_khoan_id = tk_bn.id
                LEFT JOIN tai_khoan tk_capnhat ON tt.nguoi_cap_nhat = tk_capnhat.id
                ORDER BY tt.id DESC";
        $result = $this->conn->query($sql);
        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    // Lấy tiến trình điều trị theo ID
    public function getTienTrinhDieuTriById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM tien_trinh_dieu_tri WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm tiến trình điều trị
    public function createTienTrinhDieuTri($data) {
        $stmt = $this->conn->prepare("INSERT INTO tien_trinh_dieu_tri (ho_so_benh_an_id, nguoi_cap_nhat, ghi_chu) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $data['ho_so_benh_an_id'], $data['nguoi_cap_nhat'], $data['ghi_chu']);
        return $stmt->execute();
    }

    // Sửa tiến trình điều trị
    public function updateTienTrinhDieuTri($id, $data) {
        $stmt = $this->conn->prepare("UPDATE tien_trinh_dieu_tri SET ho_so_benh_an_id = ?, nguoi_cap_nhat = ?, ghi_chu = ? WHERE id = ?");
        $stmt->bind_param("iisi", $data['ho_so_benh_an_id'], $data['nguoi_cap_nhat'], $data['ghi_chu'], $id);
        return $stmt->execute();
    }

    // Xóa tiến trình điều trị
    public function deleteTienTrinhDieuTri($id) {
        $stmt = $this->conn->prepare("DELETE FROM tien_trinh_dieu_tri WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}