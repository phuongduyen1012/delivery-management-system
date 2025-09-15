<?php
include("class/clstmdt1.php");
$p = new admin();

// Lấy maBBKK từ URL
$maBBKK = isset($_GET['maBBKK']) ? $_GET['maBBKK'] : '';

// Check if search query is set
$searchQuery = isset($_POST['key']) ? $_POST['key'] : '';

// Sắp xếp dữ liệu giảm dần theo maDonHang
$sql = "SELECT donhang.maDonHang, donhang.tenSanPham, donhang.gia, donhang.sDT, donhang.tenKH, donhang.soLuong, donhang.diaChiKH, ctbbkk.lyDo
        FROM donhang
        JOIN ctbbkk ON donhang.maDonHang = ctbbkk.maDonHang
        WHERE ctbbkk.maBBKK = '$maBBKK'";

// Append search condition if search query is provided
if (!empty($searchQuery)) {
    $sql .= " AND donhang.maDonHang LIKE '%" . mysqli_real_escape_string($p->connect(), $searchQuery) . "%'";
}

// Add order by clause
$sql .= " ORDER BY donhang.maDonHang DESC";

// Retrieve the data using the modified SQL query
$result = mysqli_query($p->connect(), $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/trangchu.css">
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" />
    <title>Chi Tiết Đơn Hàng - Biên Bản Kiểm Kê</title>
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

        th,
        td {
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
    <?php include("header.php"); ?>
    <div class="heading">
        <div class="user" style="font-size: 30px; color: #777777;">
            <b style="border-right: 1px solid #e0e0e0; margin-top:5px; margin-right: 8px; padding-right: 10px;">
                Mã đơn hàng đã lọc <?php echo $maBBKK; ?> 
            </b>
        </div>
    </div>
    <div class="container">
        <div class="list" style="font-size: 19px; background-color: #f5f5f5;">
            <div style="height: 40px"></div>
        </div>
        <p style="width: 150px; margin-top: -30px; margin-left: 40px; font-size: 17px;">Danh sách biên bản kiểm kê</p>
        <div id="search" class="search" style="margin-right: 50px; margin:-13px 40px -32px;">
            <!-- Form tìm kiếm -->
            <form class="d-flex search" action="" method="POST" style=" height: 35px; border: 1px solid white;">
                <input name="key" type="text" placeholder="Tìm kiếm..." style=" height:32px; color: black; text-indent: 10px; padding: 0px 75px 0px 0px; border: 1px solid black;" />
                <button type="submit" style="border: none; background: white;">
                    <i class="fa-solid fa-magnifying-glass" style="color: #b1b1b1; margin-right: 18px;"></i>
                </button>
            </form>
        </div>
        <table>
            <tr>
                <th>Mã đơn hàng</th>
                <th>Tên sản phẩm</th>
                <th>Số điện thoại</th>
                <th>Tên KH</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Địa chỉ khách hàng</th>
                <th>Lý do</th>
            </tr>
            <?php
            $p->xuatDHKK($sql);
            ?>
        </table>
    </div>
    <?php include("footer.php"); ?>
</body>

</html>