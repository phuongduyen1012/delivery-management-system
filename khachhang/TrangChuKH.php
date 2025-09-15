<?php
require 'phpqrcode/qrlib.php'; // Import thư viện PHP QR Code

class KhachHang {
    // Kết nối vào cơ sở dữ liệu ở đây
    public function connect() {
        $conn = mysqli_connect("localhost", "root", "", "giaohang"); // Sử dụng mysqli thay vì mysql (đã bị deprecated)
        if (!$conn) {
            echo "Khong the ket noi";
            exit();
        } else {
            mysqli_query($conn, "SET NAMES UTF8"); // Sử dụng mysqli_query thay vì mysql_query
            return $conn;
        }
    }

    // Phương thức thực hiện tìm kiếm trạng thái đơn hàng và tạo mã QR
    public function searchDonHang($maDonHang) {
        // Kết nối cơ sở dữ liệu
        $connect = $this->connect();

        // Thực hiện truy vấn SQL
        $sql = "SELECT maDonHang, trangThai, tenKH, sDT FROM donhang WHERE maDonHang = '$maDonHang'";

        // Thực hiện truy vấn và lấy kết quả
        $result = mysqli_query($connect, $sql);

        // Xử lý kết quả trả về, hiển thị trạng thái đơn hàng và mã QR
        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);

                // Ẩn một phần số điện thoại
                $soDienThoai = $row['sDT'];
                $soDienThoaiAn = 'xxxxxx' . substr($soDienThoai, -3);

                // Tạo mã QR từ mã đơn hàng
                $qrCodeContent = "Mã đơn hàng: " . $row['maDonHang'] . "\n";
                $qrCodeContent .= "Trạng thái: " . $row['trangThai'] . "\n";
                $qrCodeContent .= "Tên Khách Hàng: " . $row['tenKH'] . "\n";
                $qrCodeContent .= "Số điện thoại: " . $soDienThoaiAn;

                // Tạo đường dẫn tạm thời để lưu mã QR
                $tempDir = sys_get_temp_dir();
                $fileName = $tempDir . '/' . uniqid() . '.png';
                QRcode::png($qrCodeContent, $fileName, QR_ECLEVEL_Q, 3);

                // Đọc nội dung file và chuyển đổi thành base64
                $qrCodeData = base64_encode(file_get_contents($fileName));

                // Xóa file tạm sau khi đọc
                unlink($fileName);

                // Đóng kết nối cơ sở dữ liệu
                mysqli_close($connect);

                // Trả về mã QR như một base64 encoded image string
                return array(
                    'qrCode' => 'data:image/png;base64,' . $qrCodeData
                );
            } else {
                $message = "Không tìm thấy đơn hàng với mã $maDonHang";
                return array('error' => '<div class="error-message">' . $message . '</div>');
            }
        } else {
            $message = "Đã xảy ra lỗi trong quá trình thực hiện truy vấn.";
            return array('error' => '<div class="error-message">' . $message . '</div>');
        }
    }
}

// Kiểm tra xem dữ liệu đã được gửi từ form chưa
if (isset($_GET['maDonHang'])) {
    // Khởi tạo đối tượng KhachHang
    $khachHang = new KhachHang();

    // Lấy mã đơn hàng từ dữ liệu nhập từ form
    $maDonHang = $_GET['maDonHang'];

    // Gọi phương thức searchDonHang để tìm kiếm trạng thái đơn hàng và tạo mã QR
    $result = $khachHang->searchDonHang($maDonHang);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/cssNVK.css">
    <link rel="stylesheet" href="./css/trangchu.css">

    <title>Trang chủ Khách Hàng</title>
    <style>
        /* CSS cho hình ảnh */
        .banner-image {
            width: 50%;
            height: auto;
            max-width: 800px; /* Đặt kích thước tối đa của hình ảnh */
            display: block;
            float: left; /* Float hình ảnh sang trái */
            margin-right: 20px; /* Để tạo ra khoảng cách giữa hình ảnh và nội dung khác */
        }
        /* hiển thị màn hình chào đón */
        .search-container {
            text-align: center;
            margin-top: 160px; /* Điều chỉnh khoảng cách giữa hình ảnh và nút tìm kiếm */
        }
        /* CSS cho nút tìm kiếm */
        .search-container2 {
            text-align: right;
            margin: 20px; /* Điều chỉnh khoảng cách giữa hình ảnh và nút tìm kiếm */
        }
        .search-container2 input[type="search"] {
            padding: 10px;
            width: 200px;
        }
        .search-container2 button {
            padding: 10px 20px;
            background-color: #007bff; /* Màu nền của nút */
            color: #fff; /* Màu chữ của nút */
            border: none;
            cursor: pointer;
        }
        .search-container2 button:hover {
            background-color: #0056b3; /* Màu nền của nút khi di chuột vào */
        }
        .search-container1 {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px; /* hoặc thay đổi kích thước mong muốn */
        }
        .error-message {
            font-size: 20px; /* Tăng kích thước chữ */
            color: red; /* Thêm màu đỏ cho nổi bật */
            margin-top: 20px; /* Thêm khoảng cách trên */
            text-align: center; /* Canh giữa */
        }
        .result-container {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>
<?php
        include("header.php");
    ?>

<main>
    <div class="search-container">
        <div class="search-container1">
            <p>Chào mừng bạn đến với Giao Hàng Gò Vấp</p>
        </div>
        <div class="search-container2">
            <form action="" method="GET">
                <input type="search" name="maDonHang" placeholder="Nhập mã đơn hàng...">
                <button type="submit"><i class="fas fa-search"></i> Tìm kiếm</button>
            </form>
        </div>
    </div>
    <div>
        <div class="img">
            <img class="banner-image" src="./img/f.jpg" alt="Banner Image">
        </div>
        <div class="qr">
            <?php if (isset($result['qrCode'])): ?>
                <div class="result-container">
                    <img src="<?php echo $result['qrCode']; ?>" alt="QR Code">
                </div>
            <?php elseif (isset($result['error'])): ?>
                <?php echo $result['error']; ?>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php
        include("footer.php");
    ?>

</body>
</html>
