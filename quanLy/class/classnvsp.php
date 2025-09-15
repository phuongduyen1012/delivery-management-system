<?php
class nhanvienshiper{
    // Thuộc tính
    private $conn;
    // Phương thức khởi tạo
    public function __construct(){
        // Kết nối đến cơ sở dữ liệu khi khởi tạo đối tượng
        $this->conn = mysqli_connect("localhost", "root", "", "giaohang");

        // Kiểm tra kết nối
        if (!$this->conn) {
            die("Kết nối đến cơ sở dữ liệu thất bại: " . mysqli_connect_error());
        }
        // Đảm bảo sử dụng mã ký tự UTF-8 cho kết nối
        mysqli_set_charset($this->conn, "utf8");
    }
    //xem đơn hàng thành công
    public function xemdonhangthanhcong(){
        // Thực thi câu lệnh SQL
        $sql = " SELECT donhang.*, donhangthanhcong.anh 
        FROM donhang 
        INNER JOIN donhangthanhcong ON donhang.maDonHang = donhangthanhcong.maDonHang 
        WHERE donhang.trangthai='Thành công';
         ";
        $result = mysqli_query($this->conn, $sql);
    
        // Kiểm tra kết quả và hiển thị dữ liệu
        if (mysqli_num_rows($result) > 0) {
            // Bắt đầu bảng
            echo '<table class="table">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>Mã đơn hàng</th>';
            echo '<th>Ngày đặt hàng</th>';
            echo '<th>Số Điện thoại</th>';
            echo '<th>Tên KH</th>';
            echo '<th>Tên sản phẩm</th>';
            echo '<th>Số lượng</th>';
            echo '<th>Giá</th>';
            echo '<th>Địa chỉ khách hàng</th>';
            echo '<th>Địa chỉ shop</th>';
            echo '<th>Tình Trạng</th>';
            echo '<th>Ảnh</th>'; // Thêm cột hành động
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
    
            // Duyệt qua từng hàng kết quả
            while($row = mysqli_fetch_assoc($result)) {
                // Bắt đầu một hàng mới trong bảng
                echo '<tr>';
                // Hiển thị thông tin từ cột trong hàng
                echo '<td>' . $row["maDonHang"] . '</td>';
                echo '<td>' . $row["ngayDatHang"] . '</td>';
                echo '<td>' . $row["sDT"] . '</td>';
                echo '<td>' . $row["tenKH"] . '</td>';
                echo '<td>' . $row["tenSanPham"] . '</td>';
                echo '<td>' . $row["soLuong"] . '</td>';
                echo '<td>' . number_format($row["gia"]) . ' VND</td>';
                echo '<td>' . $row["diaChiKH"] . '</td>';
                echo '<td>' . $row["diaChiShop"] . '</td>';
                echo '<td>' . $row["trangThai"] . '</td>';
                echo '<td><img src="../shiper/img/' . $row["anh"] . '" alt="Ảnh đơn hàng" style="width: 100px; height: auto;"></td>';
                // Kết thúc hàng
                echo '</tr>';
            }
    
            // Kết thúc bảng
            echo '</tbody>';
            echo '</table>';
        } else {
            echo "Không có đơn hàng nào trong cơ sở dữ liệu.";
        }
    
        // Đóng kết nối
        mysqli_close($this->conn);
    }

    // ham canh bao 
    public function xemcanhbao(){
        // Thực thi câu lệnh SQL để lấy tất cả thông tin từ bảng canhbao
        $sql = "SELECT * FROM canhbao ORDER BY maCB DESC";
        $result = mysqli_query($this->conn, $sql);
    
        // Kiểm tra kết quả và hiển thị dữ liệu
        if (mysqli_num_rows($result) > 0) {
            // Bắt đầu bảng
            echo '<table class="table">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>Mã Shipper</th>';
            echo '<th>Lý Do</th>';
            echo '<th>Thời gian ghi nhận</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
    
            // Duyệt qua từng hàng kết quả
            while($row = mysqli_fetch_assoc($result)) {
                // Bắt đầu một hàng mới trong bảng
                echo '<tr>';
                // Hiển thị thông tin từ cột trong hàng
                echo '<td>' . $row["maShipper"] . '</td>';
                echo '<td>' . $row["lyDo"] . '</td>';
                echo '<td>' . $row["thoiGian"] . '</td>';
                // Kết thúc hàng
                echo '</tr>';
            }
    
            // Kết thúc bảng
            echo '</tbody>';
            echo '</table>';
        } else {
            echo "Không có cảnh báo nào trong cơ sở dữ liệu.";
        }
    
        // Đóng kết nối
        mysqli_close($this->conn);
    }
    
    //xem đơn hàng thất bại
    public function xemdonhangthatbai(){
        // Thực thi câu lệnh SQL
        $sql = "SELECT d.*, dtb.lyDo 
        FROM donhang d
        JOIN donhangthatbai dtb ON d.maDonHang = dtb.maDonHang
        WHERE d.trangThai = 'Thất bại';
         ";
        $result = mysqli_query($this->conn, $sql);
    
        // Kiểm tra kết quả và hiển thị dữ liệu
        if (mysqli_num_rows($result) > 0) {
            // Bắt đầu bảng
            echo '<table class="table">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>Mã đơn hàng</th>';
            echo '<th>Ngày đặt hàng</th>';
            echo '<th>Số điện thoại</th>';
            echo '<th>Giá</th>';
            echo '<th>Tên sản phẩm</th>';
            echo '<th>Số lượng</th>';
            echo '<th>Giá</th>';
            echo '<th>Địa chỉ khách hàng</th>';
            echo '<th>Địa chỉ shop</th>';
            echo '<th>Lý do</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
    
            // Duyệt qua từng hàng kết quả
            while($row = mysqli_fetch_assoc($result)) {
                // Bắt đầu một hàng mới trong bảng
                echo '<tr>';
                // Hiển thị thông tin từ cột trong hàng
                echo '<td>' . $row["maDonHang"] . '</td>';
                echo '<td>' . $row["ngayDatHang"] . '</td>';
                echo '<td>' . $row["sDT"] . '</td>';
                echo '<td>' . $row["tenKH"] . '</td>';
                echo '<td>' . $row["tenSanPham"] . '</td>';
                echo '<td>' . $row["soLuong"] . '</td>';
                echo '<td>' . number_format($row["gia"]) . ' VND</td>';

                echo '<td>' . $row["diaChiKH"] . '</td>';
                echo '<td>' . $row["diaChiShop"] . '</td>';
                echo '<td>' . $row["lyDo"] . '</td>';
                // Kết thúc hàng
                echo '</tr>';
            }
    
            // Kết thúc bảng
            echo '</tbody>';
            echo '</table>';
        } else {
            echo "Không có đơn hàng nào trong cơ sở dữ liệu.";
        }
    
        // Đóng kết nối
        mysqli_close($this->conn);
    }
    public function xemdonhangsuco(){
        // Thực thi câu lệnh SQL
        $sql = "SELECT 
        dh.*, 
        dhsc.lyDo 
    FROM 
        donhang dh
    JOIN 
        donhangsuco dhsc ON dh.maDonHang = dhsc.maDonHang
    WHERE 
        dh.trangThai = 'Sự cố';
      ";
        $result = mysqli_query($this->conn, $sql);
    
        // Kiểm tra kết quả và hiển thị dữ liệu
        if (mysqli_num_rows($result) > 0) {
            // Bắt đầu bảng
            echo '<table class="table">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>Mã đơn hàng</th>';
            echo '<th>Ngày đặt hàng</th>';
            echo '<th>Số điện thoại</th>';
            echo '<th>Tên KH</th>';
            echo '<th>Tên sản phẩm</th>';
            echo '<th>Số lượng</th>';
            echo '<th>Giá</th>';
            echo '<th>Địa chỉ khách hàng</th>';
            echo '<th>Địa chỉ shop</th>';
            echo '<th>Lý do</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
    
            // Duyệt qua từng hàng kết quả
            while($row = mysqli_fetch_assoc($result)) {
                // Bắt đầu một hàng mới trong bảng
                echo '<tr>';
                // Hiển thị thông tin từ cột trong hàng
                echo '<td>' . $row["maDonHang"] . '</td>';
                echo '<td>' . $row["ngayDatHang"] . '</td>';
                echo '<td>' . $row["sDT"] . '</td>';
                echo '<td>' . $row["tenKH"] . '</td>';
                echo '<td>' . $row["tenSanPham"] . '</td>';
                echo '<td>' . $row["soLuong"] . '</td>';
                echo '<td>' . number_format($row["gia"]) . ' VND</td>';

                echo '<td>' . $row["diaChiKH"] . '</td>';
                echo '<td>' . $row["diaChiShop"] . '</td>';
                echo '<td>' . $row["lyDo"] . '</td>';
                // Kết thúc hàng
                echo '</tr>';
            }
    
            // Kết thúc bảng
            echo '</tbody>';
            echo '</table>';
        } else {
            echo "Không có đơn hàng nào trong cơ sở dữ liệu.";
        }
    
        // Đóng kết nối
        mysqli_close($this->conn);
    }
    // Phương thức để lấy danh sách đơn hàng
    public function xemdonhangdecapnhat(){
        // Thực thi câu lệnh SQL
        $sql = "SELECT * FROM donhang where utien='Bình thường' and trangthai='Đang ở kho' and malo='maL01' ";
        $result = mysqli_query($this->conn, $sql);
    
        // Kiểm tra kết quả và hiển thị dữ liệu
        if (mysqli_num_rows($result) > 0) {
            // Bắt đầu bảng
            echo '<table class="table">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>Mã đơn hàng</th>';
            echo '<th>Ngày đặt hàng</th>';
            echo '<th>Tên sản phẩm</th>';
            echo '<th>Số lượng</th>';
            echo '<th>Giá (Đồng)</th>';
            echo '<th>Địa chỉ khách hàng</th>';
            echo '<th>Địa chỉ shop</th>';
            echo '<th>Trạng thái</th>';
            echo '<th>Hành động</th>'; // Thêm cột hành động
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
    
            // Duyệt qua từng hàng kết quả
            while($row = mysqli_fetch_assoc($result)) {
                // Bắt đầu một hàng mới trong bảng
                echo '<tr>';
                // Hiển thị thông tin từ cột trong hàng
                echo '<td>' . $row["maDonHang"] . '</td>';
                echo '<td>' . $row["ngayDatHang"] . '</td>';
                echo '<td>' . $row["tenSanPham"] . '</td>';
                echo '<td>' . $row["soLuong"] . '</td>';
                echo '<td>' . number_format($row["gia"]) . '</td>';
                echo '<td>' . $row["diaChiKH"] . '</td>';
                echo '<td>' . $row["diaChiShop"] . '</td>';
                echo '<td>' . $row["trangThai"] . '</td>';
                // Thêm nút button "Thành công" và "Thất bại"
                echo '<td>';
                echo '<button onclick="redirectToSuccessPage(\'' . $row["maDonHang"] . '\')">Thành công</button>';
                echo '  '; 
                echo '<button onclick="xuLyDonHangthatbai(\'thatbai\', \'' . $row["maDonHang"] . '\')">Thất bại</button>';

                echo ' '; 
                echo '<button onclick="xuLyDonHang(\'ghinhansuco\', \'' . $row["maDonHang"] . '\')">Ghi nhận sự cố</button>';
                echo '</td>';
                // Kết thúc hàng
                echo '</tr>';
                
            }
            
    
            // Kết thúc bảng
            echo '</tbody>';
            echo '</table>';
        } else {
            echo "Không có đơn hàng nào trong cơ sở dữ liệu.";
        }
    
        // Đóng kết nối
        mysqli_close($this->conn);
    }
    public function xemdonhang(){
        // Thực thi câu lệnh SQL
        $sql = "SELECT * FROM donhang where utien='Bình thường' and trangthai='Đang giao' and malo='maL01' ";
        $result = mysqli_query($this->conn, $sql);
    
        // Kiểm tra kết quả và hiển thị dữ liệu
        if (mysqli_num_rows($result) > 0) {
            // Bắt đầu bảng
            echo '<table class="table">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>Mã đơn hàng</th>';
            echo '<th>Ngày đặt hàng</th>';
            echo '<th>Tên sản phẩm</th>';
            echo '<th>Số lượng</th>';
            echo '<th>Giá</th>';
            echo '<th>Địa chỉ khách hàng</th>';
            echo '<th>Địa chỉ shop</th>';
            echo '<th>Trạng thái</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
    
            // Duyệt qua từng hàng kết quả
            while($row = mysqli_fetch_assoc($result)) {
                // Bắt đầu một hàng mới trong bảng
                echo '<tr>';
                // Hiển thị thông tin từ cột trong hàng
                echo '<td>' . $row["maDonHang"] . '</td>';
                echo '<td>' . $row["ngayDatHang"] . '</td>';
                echo '<td>' . $row["tenSanPham"] . '</td>';
                echo '<td>' . $row["soLuong"] . '</td>';
                echo '<td>' . number_format($row["gia"]) . '</td>';
                echo '<td>' . $row["diaChiKH"] . '</td>';
                echo '<td>' . $row["diaChiShop"] . '</td>';
                echo '<td>' . $row["trangThai"] . '</td>';
              
                // Kết thúc hàng
                echo '</tr>';
            }
    
            // Kết thúc bảng
            echo '</tbody>';
            echo '</table>';
        } else {
            echo "Không có đơn hàng nào trong cơ sở dữ liệu.";
        }
    
        // Đóng kết nối
        mysqli_close($this->conn);
    }
    
    public function layTongGia($maLocLoHang) {
    // Chuẩn bị câu lệnh SQL
    $sql = "SELECT SUM(donhang.gia) AS tongGia
            FROM donhang
            JOIN locdonhangtheokhuvuc ON donhang.maLo = locdonhangtheokhuvuc.maLoHang
            WHERE donhang.diaChiKH LIKE CONCAT('%', locdonhangtheokhuvuc.Phuong, '%')
            AND locdonhangtheokhuvuc.maLocLoHang = '$maLocLoHang'";

    // Thực thi câu lệnh SQL
    $result = mysqli_query($this->conn, $sql);
    
    // Lấy kết quả
    $row = mysqli_fetch_assoc($result);
    
    // Trả về tổng giá
    return $row['tongGia'];
}

    // thêm đơn hàng thất bại
    public function themDonHangThatBai($maDonHang, $lyDo, $maShipper) {
        // Escape các giá trị để ngăn chặn tấn công SQL Injection
        $maDonHang = mysqli_real_escape_string($this->conn, $maDonHang);
        $lyDo = mysqli_real_escape_string($this->conn, $lyDo);
        $maShipper = mysqli_real_escape_string($this->conn, $maShipper);
    
        // Thực hiện câu lệnh SQL để chèn dữ liệu
        $sqlInsert = "INSERT INTO `giaohang`.`donhangthatbai` (`maDHTB`, `maDonHang`, `lyDo`, `thoiGian`, `maShipper`) VALUES (NULL, '$maDonHang', '$lyDo', NOW(), '$maShipper')";
        mysqli_query($this->conn, $sqlInsert);
    
        // Kiểm tra xem có lỗi khi thêm dữ liệu hay không
        if(mysqli_affected_rows($this->conn) > 0) {
            // Sau khi chèn dữ liệu thành công, thực hiện cập nhật trạng thái của đơn hàng
            $sqlUpdate = "UPDATE `giaohang`.`donhang` SET `trangThai` = 'Thất bại' WHERE `maDonHang` = '$maDonHang'";
            mysqli_query($this->conn, $sqlUpdate);
        } else {
            echo "Thêm dữ liệu không thành công!";
        }
    }
    
    // tìm đơn hàng theo id
    public function timdonhang($maDonHang) {
        // Kết nối đến cơ sở dữ liệu (bạn cần thay đổi các thông số kết nối)
        $conn = new mysqli("localhost", "root", "", "giaohang");

        // Kiểm tra kết nối
        if ($conn->connect_error) {
            die("Kết nối đến CSDL thất bại: " . $conn->connect_error);
        }
        // Đảm bảo sử dụng mã ký tự UTF-8
        $conn->set_charset("utf8");

        // Chuẩn bị câu truy vấn SQL SELECT
        $sql = "SELECT * FROM donhang WHERE maDonHang = '$maDonHang'";

        // Thực hiện truy vấn
        $result = $conn->query($sql);

        // Kiểm tra và hiển thị kết quả
        if ($result->num_rows > 0) {
            // Hiển thị dữ liệu trong bảng
            echo "<table class='table'>";
            echo "<tr><th>Mã đơn hàng</th><th>Ngày đặt hàng</th><th>Tên sản phẩm</th><th>Số lượng</th><th>Giá</th><th>Địa chỉ KH</th><th>Địa chỉ shop</th><th>Trạng thái</th></tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["maDonHang"] . "</td>";
                echo "<td>" . $row["ngayDatHang"] . "</td>";
                echo "<td>" . $row["tenSanPham"] . "</td>";
                echo "<td>" . $row["soLuong"] . "</td>";
                echo "<td>" . $row["gia"] . "</td>";
                echo "<td>" . $row["diaChiKH"] . "</td>";
                echo "<td>" . $row["diaChiShop"] . "</td>";
                echo "<td>" . $row["trangThai"] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<h1>Không tìm thấy đơn hàng có mã là: $maDonHang</h1>";

        }

        // Đóng kết nối CSDL
        $conn->close();
    }
    // thêm đơn hàng sự cố
    public function themDonHangSuCo($maDonHang, $lyDo, $maShipper) {
        // Escape các giá trị để ngăn chặn tấn công SQL Injection
        $maDonHang = mysqli_real_escape_string($this->conn, $maDonHang);
        $lyDo = mysqli_real_escape_string($this->conn, $lyDo);
        $maShipper = mysqli_real_escape_string($this->conn, $maShipper);
    
        // Thực hiện câu lệnh SQL để chèn dữ liệu
        $sqlInsert = "INSERT INTO `giaohang`.`donhangsuco` (`maDHSK`, `maDonHang`, `lyDo`, `thoiGian`, `maShipper`) VALUES (NULL, '$maDonHang', '$lyDo', NOW(), '$maShipper')";
    
        if (mysqli_query($this->conn, $sqlInsert)) {
            // Sau khi chèn dữ liệu thành công, thực hiện cập nhật trạng thái của đơn hàng
            $sqlUpdate = "UPDATE `giaohang`.`donhang` SET `trangThai` = 'Sự cố' WHERE `maDonHang` = '$maDonHang'";
            if (!mysqli_query($this->conn, $sqlUpdate)) {
                echo "Lỗi: " . mysqli_error($this->conn);
            }
        } else {
            echo "Lỗi: " . mysqli_error($this->conn);
        }
    }
    
    
    // Destructor để đóng kết nối


}
?>
