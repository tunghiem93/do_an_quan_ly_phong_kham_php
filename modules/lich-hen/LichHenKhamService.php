<?php
class LichHenKhamService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả lịch hẹn khám (join với bệnh nhân và bác sĩ để lấy tên)
    public function getAllLichHenKham() {
        $sql = "SELECT lhk.*, bn.ma_so_benh_an, tk_bn.ho_va_ten AS ten_benh_nhan, bs.id AS bac_si_id, tk_bs.ho_va_ten AS ten_bac_si
                FROM lich_hen_kham lhk
                JOIN benh_nhan bn ON lhk.benh_nhan_id = bn.id
                JOIN tai_khoan tk_bn ON bn.tai_khoan_id = tk_bn.id
                JOIN bac_si bs ON lhk.bac_si_id = bs.id
                JOIN tai_khoan tk_bs ON bs.tai_khoan_id = tk_bs.id
                ORDER BY lhk.id DESC";
        $result = $this->conn->query($sql);
        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    // Lấy lịch hẹn khám theo ID
    public function getLichHenKhamById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM lich_hen_kham WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm lịch hẹn khám
    public function createLichHenKham($data) {
        $stmt = $this->conn->prepare("INSERT INTO lich_hen_kham (benh_nhan_id, bac_si_id, thoi_gian_hen, trang_thai, ghi_chu) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $data['benh_nhan_id'], $data['bac_si_id'], $data['thoi_gian_hen'], $data['trang_thai'], $data['ghi_chu']);
        return $stmt->execute();
    }

    // Sửa lịch hẹn khám
    public function updateLichHenKham($id, $data) {
        $stmt = $this->conn->prepare("UPDATE lich_hen_kham SET benh_nhan_id = ?, bac_si_id = ?, thoi_gian_hen = ?, trang_thai = ?, ghi_chu = ? WHERE id = ?");
        $stmt->bind_param("iisssi", $data['benh_nhan_id'], $data['bac_si_id'], $data['thoi_gian_hen'], $data['trang_thai'], $data['ghi_chu'], $id);
        return $stmt->execute();
    }

    // Xóa lịch hẹn khám
    public function deleteLichHenKham($id) {
        $stmt = $this->conn->prepare("DELETE FROM lich_hen_kham WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}