<?php
session_start(); // Bắt đầu phiên

// Kiểm tra xem có mã đơn hàng và maLocLoHang được truyền qua URL không
if (isset($_GET['maDonHang']) && isset($_GET['maLocLoHang'])) {
    $maDonHang = $_GET['maDonHang'];
    $maLocLoHang = $_GET['maLocLoHang'];

    // Lấy maShipper từ phiên
    if (isset($_SESSION['maShipper'])) {
        $maShipper = $_SESSION['maShipper'];
    } else {
        // Xử lý khi không có maShipper trong phiên
        die("Không tìm thấy mã người giao hàng. Vui lòng đăng nhập lại.");
    }

    // Xử lý khi có mã đơn hàng
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Kiểm tra và lấy dữ liệu từ form
        if (isset($_POST['lyDo']) && !empty($_POST['lyDo'])) {
            $lyDo = $_POST['lyDo'];

            // Thực hiện kết nối đến cơ sở dữ liệu và thêm dữ liệu vào bảng donhangthatbai
            include_once("class/classnvsp.php");
            $nhanvienshiper = new nhanvienshiper(); // Tạo đối tượng
            $nhanvienshiper->themDonHangThatBai($maDonHang, $lyDo, $maShipper); // Gọi phương thức để thêm dữ liệu

            // Hiển thị thông báo thành công
            echo '<meta charset="UTF-8">';
            echo "<script>alert('Đã cập nhật thành tình trạng đơn hàng thất bại');</script>";

            // Chuyển hướng về trang xem đơn hàng
            echo "<script>window.location='xemdonhang.php?maLocLoHang={$maLocLoHang}'</script>";
            exit; // Kết thúc script sau khi chuyển hướng
        } else {
            // Hiển thị thông báo lỗi khi lý do không được nhập
            echo "<script>alert('Vui lòng nhập lý do.');</script>";
        }
    }
} else {
    die("Thiếu thông tin mã đơn hàng hoặc mã lô lọc hàng.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Đơn hàng thất bại</title>
    <meta http-equiv="Content-Language" content="vi">
</head>
<body>
<form method="post">
    <label for="lyDo">Lý do:</label><br>
    <textarea id="lyDo" name="lyDo" rows="4" cols="50" placeholder="Nhập lý do khách hàng không nhận..."></textarea><br>
    <input type="submit" name="submit" value="Đơn hàng thất bại">
</form>
</body>
</html>
