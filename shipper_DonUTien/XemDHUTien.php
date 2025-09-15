<?php
include_once("class.php");
$nhanvienshiper = new nhanvienshipperutien(); // Sử dụng cùng một biến để tạo đối tượng
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin Đơn hàng</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Thông tin Đơn hàng</h2>
    <?php
    // Kết nối đến cơ sở dữ liệu
    $conn = mysqli_connect("localhost", "root", "", "giaohang");

    // Kiểm tra kết nối
    if (!$conn) {
        die("Kết nối đến cơ sở dữ liệu thất bại: " . mysqli_connect_error());
    }

    // Đảm bảo sử dụng mã ký tự UTF-8 cho kết nối
    mysqli_set_charset($conn, "utf8");

    // Thực hiện câu lệnh SQL
    $sql = "SELECT * FROM donhang WHERE uTien='Ưu tiên' AND trangThai='Đang giao'";
    $result = mysqli_query($conn, $sql);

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

    // Đóng kết nối
    mysqli_close($conn);
    ?>
</body>
</html>
