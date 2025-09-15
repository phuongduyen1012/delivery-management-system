<?php
class nhanvienshipperutien {
    // Khai báo thuộc tính
    private $conn;

    // Phương thức khởi tạo
    public function __construct() {
        // Kết nối đến cơ sở dữ liệu
        $this->conn = mysqli_connect("localhost", "root", "", "giaohang");

        // Kiểm tra kết nối
        if (!$this->conn) {
            die("Kết nối đến cơ sở dữ liệu thất bại: " . mysqli_connect_error());
        }

        // Đảm bảo sử dụng mã ký tự UTF-8 cho kết nối
        mysqli_set_charset($this->conn, "utf8");
    }

    // Phương thức để lấy danh sách đơn hàng ưu tiên đang giao
    public function layDanhSachDonHang() {
        // Thực hiện câu lệnh SQL
        $sql = "SELECT * FROM donhang WHERE uTien='Ưu tiên' AND trangThai='Đang giao'";
        $result = mysqli_query($this->conn, $sql);
        

        // Kiểm tra kết quả và hiển thị dữ liệu
        if (mysqli_num_rows($result) > 0) {
            echo '<table>';
            echo '<tr><th>Mã đơn hàng</th><th>Ngày đặt hàng</th><th>Tên sản phẩm</th><th>Ưu tiên</th><th>Số lượng</th><th>Giá</th><th>Địa chỉ khách hàng</th><th>Địa chỉ shop</th><th>Trạng thái</th></tr>';
            while ($row = mysqli_fetch_assoc($result)) {
                
                echo '<tr>';
                echo '<td>' . $row["maDonHang"] . '</td>';
                echo '<td>' . $row["ngayDatHang"] . '</td>';
                echo '<td>' . $row["tenSanPham"] . '</td>';
                echo '<td>' . $row["uTien"] . '</td>';
                echo '<td>' . $row["soLuong"] . '</td>';
                echo '<td>' . $row["gia"] . '</td>';
                echo '<td>' . $row["diaChiKH"] . '</td>';
                echo '<td>' . $row["diaChiShop"] . '</td>';
                echo '<td>' . $row["trangThai"] . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo "Không có đơn hàng nào thỏa điều kiện.";
            
        }
    }

    // Phương thức để đóng kết nối
    public function dongKetNoi() {
        mysqli_close($this->conn);
    }
}
?>
