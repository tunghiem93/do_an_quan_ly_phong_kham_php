<?php
class HoSoBenhAnService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả hồ sơ bệnh án (join với bệnh nhân và bác sĩ để lấy tên)
    public function getAllHoSoBenhAn() {
        $sql = "SELECT hsba.*, bn.ma_so_benh_an, tk_bn.ho_va_ten AS ten_benh_nhan, bs.id AS bac_si_id, tk_bs.ho_va_ten AS ten_bac_si
                FROM ho_so_benh_an hsba
                JOIN benh_nhan bn ON hsba.benh_nhan_id = bn.id
                JOIN tai_khoan tk_bn ON bn.tai_khoan_id = tk_bn.id
                LEFT JOIN bac_si bs ON hsba.bac_si_id = bs.id
                LEFT JOIN tai_khoan tk_bs ON bs.tai_khoan_id = tk_bs.id
                ORDER BY hsba.id DESC";
        $result = $this->conn->query($sql);
        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    // Lấy hồ sơ bệnh án theo ID
    public function getHoSoBenhAnById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM ho_so_benh_an WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm hồ sơ bệnh án
    public function createHoSoBenhAn($data) {
        $stmt = $this->conn->prepare("INSERT INTO ho_so_benh_an (benh_nhan_id, bac_si_id, chan_doan, phac_do_dieu_tri) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $data['benh_nhan_id'], $data['bac_si_id'], $data['chan_doan'], $data['phac_do_dieu_tri']);
        return $stmt->execute();
    }

    // Sửa hồ sơ bệnh án
    public function updateHoSoBenhAn($id, $data) {
        $stmt = $this->conn->prepare("UPDATE ho_so_benh_an SET benh_nhan_id = ?, bac_si_id = ?, chan_doan = ?, phac_do_dieu_tri = ? WHERE id = ?");
        $stmt->bind_param("iissi", $data['benh_nhan_id'], $data['bac_si_id'], $data['chan_doan'], $data['phac_do_dieu_tri'], $id);
        return $stmt->execute();
    }

    // Xóa hồ sơ bệnh án
    public function deleteHoSoBenhAn($id) {
        $stmt = $this->conn->prepare("DELETE FROM ho_so_benh_an WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}