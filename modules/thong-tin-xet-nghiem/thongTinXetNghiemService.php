<?php
class ThongTinXetNghiemService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả thông tin xét nghiệm (join với hồ sơ bệnh án để lấy mã số bệnh án)
    public function getAllThongTinXetNghiem() {
        $sql = "SELECT xn.*, hsba.id AS ho_so_benh_an_id, bn.ma_so_benh_an, tk_bn.ho_va_ten AS ten_benh_nhan
                FROM thong_tin_xet_nghiem xn
                JOIN ho_so_benh_an hsba ON xn.ho_so_benh_an_id = hsba.id
                JOIN benh_nhan bn ON hsba.benh_nhan_id = bn.id
                JOIN tai_khoan tk_bn ON bn.tai_khoan_id = tk_bn.id
                ORDER BY xn.id DESC";
        $result = $this->conn->query($sql);
        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    // Lấy thông tin xét nghiệm theo ID
    public function getThongTinXetNghiemById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM thong_tin_xet_nghiem WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm thông tin xét nghiệm
    public function createThongTinXetNghiem($data) {
        $stmt = $this->conn->prepare("INSERT INTO thong_tin_xet_nghiem (ho_so_benh_an_id, loai_xet_nghiem, thoi_gian_xet_nghiem, ket_qua) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $data['ho_so_benh_an_id'], $data['loai_xet_nghiem'], $data['thoi_gian_xet_nghiem'], $data['ket_qua']);
        return $stmt->execute();
    }

    // Sửa thông tin xét nghiệm
    public function updateThongTinXetNghiem($id, $data) {
        $stmt = $this->conn->prepare("UPDATE thong_tin_xet_nghiem SET ho_so_benh_an_id = ?, loai_xet_nghiem = ?, thoi_gian_xet_nghiem = ?, ket_qua = ? WHERE id = ?");
        $stmt->bind_param("isssi", $data['ho_so_benh_an_id'], $data['loai_xet_nghiem'], $data['thoi_gian_xet_nghiem'], $data['ket_qua'], $id);
        return $stmt->execute();
    }

    // Xóa thông tin xét nghiệm
    public function deleteThongTinXetNghiem($id) {
        $stmt = $this->conn->prepare("DELETE FROM thong_tin_xet_nghiem WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}