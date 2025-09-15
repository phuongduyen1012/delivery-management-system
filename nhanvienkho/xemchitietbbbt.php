<?php
include("class/clstmdt1.php");
$p = new admin();

// Lấy maBBBT từ URL
$maBBBT = isset($_GET['maBBBT']) ? $_GET['maBBBT'] : '';

// Check if search query is set
$searchQuery = isset($_POST['key']) ? $_POST['key'] : '';

// Set số người dùng trên mỗi trang
$usersPerPage = 5;

// Lấy trang hiện tại từ tham số URL
$current_page = isset($_GET['page']) ? $_GET['page'] : 1;

// Lấy tổng số người dùng cho phân trang
// $totalUsers = mysqli_num_rows(mysqli_query($p->connect(), "SELECT donhang.maDonHang
//         FROM donhang
//         JOIN ctbbbt ON donhang.maDonHang = ctbbbt.maDonHang
//         WHERE ctbbbt.maBBBT = '$maBBBT'"));

// Tính tổng số trang chỉ khi có người dùng
$totalPages = ($totalUsers > 0) ? ceil($totalUsers / $usersPerPage) : 0;

// Tính vị trí bắt đầu cho câu truy vấn SQL
$offset = ($current_page - 1) * $usersPerPage;

// Sắp xếp dữ liệu giảm dần theo maDonHang
$sql = "SELECT donhang.maDonHang, donhang.tenSanPham, donhang.gia, donhang.sDT, donhang.tenKH, donhang.soLuong, donhang.diaChiKH, ctbbbt.lyDo
        FROM donhang
        JOIN ctbbbt ON donhang.maDonHang = ctbbbt.maDonHang
        WHERE ctbbbt.maBBBT = '$maBBBT'";

// Append search condition if search query is provided
if (!empty($searchQuery)) {
    $sql .= " AND donhang.maDonHang LIKE '%" . mysqli_real_escape_string($p->connect(), $searchQuery) . "%'";
}

// Add pagination limit to SQL query
$sql .= " ORDER BY donhang.maDonHang DESC LIMIT $offset, $usersPerPage";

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
    <title>Chi Tiết Đơn Hàng</title>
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

        .pagination-left,
        .pagination-right,
        .pagination-child,
        .pagination-four,
        .pagination-one {
            float: right;
            margin-top: 30px;
            margin-right: 6px;
            width: 34px;
            height: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #101112;
            background-color: #d7e1f2;
        }

        .pagination-child a {
            color: black;
            text-decoration: none;
        }

        .current-page-container {
            background-color: #91aadc;
            font-weight: bold;
        }

        .pagination-left-disabled,
        .pagination-one-disabled,
        .pagination-four-disabled,
        .pagination-right-disabled {
            color: #c9c9c9;
            background: #f2f2f2;
            border: 1px solid #d1d1d1;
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
            <b style="border-right: 1px solid #e0e0e0; margin-top:5px; margin-right: 8px; padding-right: 10px;">Mã đơn hàng đã lọc <?php echo $maBBBT; ?> </b>
        </div>
    </div>
    <div class="container">
        <div class="list" style="font-size: 19px; background-color: #f5f5f5;">
            <div style="height: 40px"></div>
        </div>
        <p style="width: 150px; margin-top: -30px; margin-left: 40px; font-size: 17px;">Danh sách Đơn Hàng</p>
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
            $p->xuatDHBT($sql);
            ?>
        </table>
        <!-- Phân trang -->
        <div class="pagination" style="margin-right: 70px;">
            <!-- Các nút phân trang -->
        </div>
    </div>
    <?php include("footer.php"); ?>
</body>

</html>
