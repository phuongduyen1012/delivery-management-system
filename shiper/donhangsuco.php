<?php
session_start(); // Bắt đầu phiên
// Kiểm tra xem có mã đơn hàng được truyền qua URL không
if(isset($_GET['maDonHang'])) {
    $maDonHang = $_GET['maDonHang'];
    $maLocLoHang = isset($_GET['maLocLoHang']) ? $_GET['maLocLoHang'] : '';

    // Lấy mã người giao hàng từ phiên
    if (isset($_SESSION['maShipper'])) {
        $maShipper = $_SESSION['maShipper'];
    } else {
        // Xử lý khi không có mã người giao hàng trong phiên
        die("Không tìm thấy mã người giao hàng. Vui lòng đăng nhập lại.");
    }

    // Xử lý khi có mã đơn hàng
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Kiểm tra và lấy dữ liệu từ form
        if(isset($_POST['lyDo']) && !empty($_POST['lyDo'])) {
            $lyDo = $_POST['lyDo'];

            // Thực hiện kết nối đến cơ sở dữ liệu và thêm dữ liệu vào bảng donhangsuco
            include_once("class/classnvsp.php");
            $nhanvienshiper = new nhanvienshiper(); // Tạo đối tượng
            $nhanvienshiper->themDonHangSuCo($maDonHang, $lyDo, $maShipper); // Gọi phương thức để thêm dữ liệu

            // Hiển thị thông báo thành công
            echo '<meta charset="UTF-8">';
            echo "<script>alert('Cập nhật đơn hàng sự cố.');</script>";

            // Chuyển hướng về trang xem đơn hàng
            echo "<script>window.location='xemdonhang.php?maLocLoHang={$maLocLoHang}'</script>";
            exit; // Kết thúc script sau khi chuyển hướng
        } else {
            // Hiển thị thông báo lỗi khi lý do không được nhập
            echo "<script>alert('Vui lòng nhập lý do.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng sự cố</title>
    <meta http-equiv="Content-Language" content="vi">
</head>
<body>
<form method="post">
    <label for="lyDo">Lý do:</label><br>
    <textarea id="lyDo" name="lyDo" rows="4" cols="50" placeholder="Nhập sự cố.."></textarea><br>
    <input type="submit" value="Submit">
</form>
</body>
</html>
