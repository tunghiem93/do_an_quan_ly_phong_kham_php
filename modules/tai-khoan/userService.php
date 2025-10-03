<?php
require_once __DIR__ . '/../../config/config.php';

class UserService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy danh sách tất cả user, KHÔNG trả về mật khẩu
    public function getAllUsers() {
        $sql = "SELECT id, ten_dang_nhap, email, so_dien_thoai, ho_va_ten, ngay_sinh, gioi_tinh, dia_chi, vai_tro, ngay_tao, ngay_cap_nhat 
                FROM tai_khoan 
                ORDER BY id DESC";
        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    // Thêm user mới với đầy đủ thông tin, mã hóa mật khẩu
    public function createUser($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO tai_khoan (ten_dang_nhap, mat_khau, email, so_dien_thoai, ho_va_ten, ngay_sinh, gioi_tinh, dia_chi, vai_tro, ngay_tao)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $hashedPassword = password_hash($data['mat_khau'], PASSWORD_BCRYPT);
        $stmt->bind_param(
            "sssssssss",
            $data['ten_dang_nhap'],
            $hashedPassword,
            $data['email'],
            $data['so_dien_thoai'],
            $data['ho_va_ten'],
            $data['ngay_sinh'],
            $data['gioi_tinh'],
            $data['dia_chi'],
            $data['vai_tro']
        );
        return $stmt->execute();
    }

    // Lấy thông tin user theo ID, KHÔNG trả về mật khẩu
    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT id, ten_dang_nhap, email, so_dien_thoai, ho_va_ten, ngay_sinh, gioi_tinh, dia_chi, vai_tro, ngay_tao, ngay_cap_nhat FROM tai_khoan WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Cập nhật user với đầy đủ thông tin
    public function updateUser($id, $data) {
        if (!empty($data['mat_khau'])) {
            // Nếu có mật khẩu mới thì hash lại và cập nhật
            $hashedPassword = password_hash($data['mat_khau'], PASSWORD_BCRYPT);
            $stmt = $this->conn->prepare("
                UPDATE tai_khoan 
                SET ten_dang_nhap=?, mat_khau=?, email=?, so_dien_thoai=?, ho_va_ten=?, ngay_sinh=?, gioi_tinh=?, dia_chi=?, vai_tro=?, ngay_cap_nhat=NOW() 
                WHERE id=?
            ");
            $stmt->bind_param(
                "sssssssssi",
                $data['ten_dang_nhap'],
                $hashedPassword,
                $data['email'],
                $data['so_dien_thoai'],
                $data['ho_va_ten'],
                $data['ngay_sinh'],
                $data['gioi_tinh'],
                $data['dia_chi'],
                $data['vai_tro'],
                $id
            );
        } else {
            $stmt = $this->conn->prepare("
                UPDATE tai_khoan 
                SET ten_dang_nhap=?, email=?, so_dien_thoai=?, ho_va_ten=?, ngay_sinh=?, gioi_tinh=?, dia_chi=?, vai_tro=?, ngay_cap_nhat=NOW()
                WHERE id=?
            ");
            $stmt->bind_param(
                "sssssssii",
                $data['ten_dang_nhap'],
                $data['email'],
                $data['so_dien_thoai'],
                $data['ho_va_ten'],
                $data['ngay_sinh'],
                $data['gioi_tinh'],
                $data['dia_chi'],
                $data['vai_tro'],
                $id
            );
        }
        return $stmt->execute();
    }

    // Xóa user
    public function deleteUser($id) {
        $stmt = $this->conn->prepare("DELETE FROM tai_khoan WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Kiểm tra đăng nhập (verify mật khẩu)
    public function verifyUser($ten_dang_nhap, $mat_khau) {
        $stmt = $this->conn->prepare("SELECT mat_khau FROM tai_khoan WHERE ten_dang_nhap = ?");
        $stmt->bind_param("s", $ten_dang_nhap);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            // Dùng password_verify để kiểm tra
            return password_verify($mat_khau, $row['mat_khau']);
        }
        return false;
    }
}