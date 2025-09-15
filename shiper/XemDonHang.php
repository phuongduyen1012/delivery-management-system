<?php
session_start(); // Bắt đầu phiên
include("class/clstmdt1.php");
include("class/classnvsp.php");

$p = new admin();
if (isset($_SESSION['maShipper'])) {
    $maShipper = $_SESSION['maShipper'];
    $encodedMaShipper = base64_encode($maShipper);
}

// Lấy maLocLoHang từ URL
$maLocLoHang = isset($_GET['maLocLoHang']) ? $_GET['maLocLoHang'] : '';

// Lấy maDonHang từ form tìm kiếm
$key = isset($_GET['key']) ? $_GET['key'] : '';

// Lấy giá trị của daGiao
$daGiaoQuery = "SELECT daGiao FROM locdonhangtheokhuvuc WHERE maLocLoHang = '$maLocLoHang'";
$daGiaoResult = mysqli_query($p->connect(), $daGiaoQuery);
$daGiaoRow = mysqli_fetch_assoc($daGiaoResult);
$daGiao = isset($daGiaoRow['daGiao']) ? $daGiaoRow['daGiao'] : '';

// Sắp xếp dữ liệu giảm dần (mới - cũ) theo maDonHang
$sql = "SELECT donhang.*
        FROM donhang
        JOIN locdonhangtheokhuvuc ON donhang.maLo = locdonhangtheokhuvuc.maLoHang
        WHERE donhang.diaChiKH LIKE CONCAT('%', locdonhangtheokhuvuc.Phuong, '%')
        AND locdonhangtheokhuvuc.maLocLoHang = '$maLocLoHang'";

if ($key) {
    $sql .= " AND donhang.maDonHang LIKE '%$key%'";
}

$sql .= " ORDER BY maDonHang DESC";

// Retrieve the data using the modified SQL query
$result = mysqli_query($p->connect(), $sql);

// Total query to calculate the total amount
$totalQuery = "SELECT SUM(donhang.gia) AS tongGia
               FROM donhang
               JOIN locdonhangtheokhuvuc ON donhang.maLo = locdonhangtheokhuvuc.maLoHang
               WHERE donhang.diaChiKH LIKE CONCAT('%', locdonhangtheokhuvuc.Phuong, '%')
               AND locdonhangtheokhuvuc.maLocLoHang = '$maLocLoHang'";

if ($key) {
    $totalQuery .= " AND donhang.maDonHang LIKE '%$key%'";
}

// Execute the total query
$totalResult = mysqli_query($p->connect(), $totalQuery);

// Fetch the result
$totalRow = mysqli_fetch_assoc($totalResult);

// Get the total amount
$tongGia = isset($totalRow['tongGia']) ? $totalRow['tongGia'] : 0;

// Handle the "Đã Xong" button click
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['dagiao'])) {
    $updateSql = "UPDATE `locdonhangtheokhuvuc` 
                  SET `daGiao` = 'Đã giao' 
                  WHERE `maLocLoHang` = '$maLocLoHang'";

    if (mysqli_query($p->connect(), $updateSql)) {
        echo "<script>alert('Cập nhật thành công');</script>";
        echo "<script>window.location.href = 'danhsachlohang.php?maShipper=$encodedMaShipper';</script>";
    } else {
        echo "Lỗi cập nhật: " . mysqli_error($p->connect());
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        function xuLyDonHangthatbai(action, maDonHang, maLocLoHang) {
            if (action === 'thatbai') {
                window.location.href = 'donhangthatbai.php?maDonHang=' + maDonHang + '&maLocLoHang=' + maLocLoHang;
            }
        }

        function xuLyDonHang(action, maDonHang, maLocLoHang) {
            if (action === 'ghinhansuco') {
                window.location.href = 'donhangsuco.php?maDonHang=' + maDonHang + '&maLocLoHang=' + maLocLoHang;
            }
        }

        function redirectToSuccessPage(maDonHang, maLocLoHang) {
            window.location.href = 'donhangthanhcong.php?maDonHang=' + maDonHang + '&maLocLoHang=' + maLocLoHang;
        }
    </script>
    <link rel="stylesheet" href="css/trangchu.css">
    <link rel="stylesheet" href="../quanLy/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" />
    <title>Trang Chủ</title>
    <style>
        .list {
            margin: -6px;
            border: 1px solid #e3dede;
            margin-top: -11px;
        }
        .setting i {
            position: fixed;
            margin-top: 19px;
            margin-left: 217px;
        }
        .search i.fa-solid {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }
        .user button {
            background-color: #4ba84b;
            color: white;
            padding: 8px 15px 8px 25px;
            border: none;
        }
        table {
            border-collapse: collapse;
            width: 98%;
            margin-left: 1%;
            font-size: 14px;
        }
        th, td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        td {
            word-wrap: break-word;
            max-width: 100px;
        }
        td:hover {
            overflow: visible !important;
            white-space: normal !important;
            text-overflow: unset !important;
        }
        #exportXMLButton {
            background-color: #4472c4;
            color: white;
            padding: 5px 25px 7px;
            border: none;
            border-radius: 8px;
            margin-right: 15px;
            font-size: 17px;
            margin-top: 41px;
        }
        .user {
            width: 70%;
            float: left;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
<?php
include("header.php");
?>
    <div class="heading">
        <div class="user" style="font-size: 30px; color: #777777;">
            <b style="border-right: 1px solid #e0e0e0; margin-top:5px; margin-right: 8px; padding-right: 10px;">Đơn hàng bạn cần giao </b>
        </div>
    </div>
    <div class="container">
        <div class="list" style="font-size: 19px; background-color: #f5f5f5;">
            <div style="height: 40px"></div>
        </div>
        <p style="width: 200px; margin-top: -30px; margin-left: 40px; font-size: 17px;">Danh sách đơn Hàng</p>
        <div id="search" class="search" style="margin-right: 50px; margin:-13px 40px -32px;">
        <form class="d-flex search" action="" method="GET" style="height: 35px; border: 1px solid white;">
            <input name="key" type="text" placeholder="Tìm kiếm mã đơn hàng" style="height:32px; color: black; text-indent: 10px; padding: 0px 75px 0px 0px; border: 1px solid black;" />
            <input type="hidden" name="maLocLoHang" value="<?php echo $maLocLoHang; ?>" />
            <button type="submit" style="border: none; background: white;">
                <i class="fa-solid fa-magnifying-glass" style="color: #b1b1b1; margin-right: 18px;"></i>
            </button>
        </form>

        </div>
        <table>
            <tr>
                <th>Mã đơn hàng</th>
                <th>Ngày đặt hàng</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Số điện thoại</th>
                <th>Tên KH</th>
                <th>Địa chỉ khách hàng</th>
                <th>Địa chỉ shop</th>
                <th>Tình trạng</th>
                <th>Đơn hàng thành công</th>
                <th>Đơn hàng thất bại</th>
                <th>Đơn Hàng sự cố</th>
            </tr>
            <?php
            if (mysqli_num_rows($result) > 0) {
                $p->xuatDonHang($sql, $maLocLoHang);
            } else {
                echo '<tr><td colspan="13" style="text-align: center;">Đơn hàng không được tìm thấy</td></tr>';
            }
            ?>
        </table>
        <table>
            <tr>
                <th>Tổng tiền đơn hàng</th>
                <th><?php echo number_format($tongGia, 0, ',', '.'); ?> VND</th>
            </tr>
        </table>
        <?php if ($daGiao !== 'Đã giao') { ?>
        <form method="POST" style="text-align: left; margin-top: 20px;">
            <button type="submit" name="dagiao">Đã giao xong lô hàng</button>
        </form>
        <?php } ?>
    </div>
    <?php
        include("footer.php");
    ?>
</body>
</html>
