<?php
session_start(); // Bắt đầu phiên

if(isset($_GET['maDonHang'])) {
    $maDonHang = $_GET['maDonHang'];
    $maLocLoHang = isset($_GET['maLocLoHang']) ? $_GET['maLocLoHang'] : '';
    $maShipper = isset($_SESSION['maShipper']) ? $_SESSION['maShipper'] : null; // Lấy mã shipper từ phiên đăng nhập
    if(!$maShipper) {
        die("No maShipper found in session. Please log in again.");
    }
    // echo "Mã Shipper: " . $maShipper . "<br>";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if(isset($_FILES['fileToUpload']) && $_FILES['fileToUpload']['error'] === UPLOAD_ERR_OK) {
            $targetDir = "img/";
            $fileName = $_FILES['fileToUpload']['name'];
            $targetFile = $targetDir . basename($fileName);
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $allowedExtensions = array("jpg", "jpeg", "png", "gif");

            if(!in_array($imageFileType, $allowedExtensions)) {
                echo "<script>alert('Chỉ cho phép tải lên các tệp JPG, JPEG, PNG & GIF.');</script>";
            } else {
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
                    $conn = new mysqli("localhost", "root", "", "giaohang");
                    if ($conn->connect_error) {
                        die("Kết nối thất bại: " . $conn->connect_error);
                    }
                    $conn->set_charset("utf8");
                    $sql = "INSERT INTO donhangthanhcong (maDHTC, maDonHang, anh, thoigian, maShipper) VALUES (NULL, '$maDonHang', '$fileName', NOW(), '$maShipper')";

                    if ($conn->query($sql) === TRUE) {
                        $sqlUpdate = "UPDATE `giaohang`.`donhang` SET `trangThai` = 'Thành công' WHERE `maDonHang` = '$maDonHang'";
                        if ($conn->query($sqlUpdate) === TRUE) {
                            echo '<meta charset="UTF-8">';
                            echo "<script>alert('Cập nhật đơn hàng thành công và ảnh đã được tải lên.');</script>";
                            echo "<script>window.location='xemdonhang.php?maLocLoHang=$maLocLoHang'</script>";
                            exit;
                        } else {
                            echo "<script>alert('Có lỗi xảy ra khi cập nhật trạng thái của đơn hàng.');</script>";
                        }
                    } else {
                        echo "<script>alert('Có lỗi xảy ra khi thêm dữ liệu vào cơ sở dữ liệu.');</script>";
                    }
                    $conn->close();
                } else {
                    echo "<script>alert('Vui lòng upload file của bạn');</script>";
                }
            }
        } else {
            echo "<script>alert('Vui lòng upload file của bạn');</script>";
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
    <title>Đơn hàng thành công</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="Content-Language" content="vi">
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <label for="fileToUpload">Chọn ảnh:</label><br>
        <br>
        <input type="file" name="fileToUpload" id="fileToUpload">
        <input type="submit" value="Upload" name="upload">
    </form>
</body>
</html>
