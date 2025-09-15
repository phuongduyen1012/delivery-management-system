<?php
include_once("class/classnvsp.php");
$nhanvienshiper = new nhanvienshiper(); // Sử dụng cùng một biến để tạo đối tượng

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        function xuLyDonHangthatbai(action, maDonHang) {
            // Kiểm tra hành động
            if (action === 'thatbai') {
                // Chuyển đến trang khác và truyền mã đơn hàng
                window.location.href = 'donhangthatbai.php?maDonHang=' + maDonHang;
            } else {
                // Xử lý hành động khác nếu cần
            }
        }
    </script>
     <script>
        function xuLyDonHang(action, maDonHang) {
            // Kiểm tra hành động
            if (action === 'ghinhansuco') {
                // Chuyển đến trang khác và truyền mã đơn hàng
                window.location.href = 'donhangsuco.php?maDonHang=' + maDonHang;
            } else {
                // Xử lý hành động khác nếu cần
            }
        }
    </script>
    <script>
        // Hàm xử lý khi nhấn nút thành công
        function redirectToSuccessPage(maDonHang) {
            // Chuyển hướng đến trang donhangthanhcong.php với tham số mã đơn hàng
            window.location.href = 'donhangthanhcong.php?maDonHang=' + maDonHang;
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/cssNVK.css">
    <style>
        /* CSS cho bảng */
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 20px; /* Kích thước chữ lớn hơn, bạn có thể điều chỉnh kích thước theo ý muốn */
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
        }
    </style>
    <title>Trang chủ</title>
</head>
<body> 
    <main>
        <div class="container">
            <?php
                // Hiển thị danh sách đơn hàng
                $nhanvienshiper->xemdonhangdecapnhat();
            ?>
        </div>
    </main>
   
    <?php
        include("footer.php");
    ?>
</body>
</html>
