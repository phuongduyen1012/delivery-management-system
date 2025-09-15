<?php
include("class/clstmdt1.php");
$p = new admin();

// Get the search key from the form submission
$searchKey = isset($_POST['key']) ? $_POST['key'] : '';

// Set the number of users per page
$usersPerPage = 5;

// Set the default SQL query
$sql = "SELECT maLocLoHang, Phuong, tinhTrang FROM `locdonhangtheokhuvuc`";

// Append the search condition if the search key is not empty
if (!empty($searchKey)) {
    $sql .= " WHERE maLocLoHang LIKE '%$searchKey%'";
}

// Retrieve the data using the SQL query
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

    <!-- <link rel="stylesheet" href="TrangEdit.php"> -->
    <!-- <link rel="stylesheet" href="TrangCopy.php"> -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" />

    <title>Đơn Hàng Khu Vực</title>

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
            /* Loại bỏ đường viền */
        }

        /*Chuyen Trang*/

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
            /* Màu xám cho các trang khác */
            text-decoration: none;
            /* Mất dấu gạch chân */
        }

        /*trang hiện tại */
        .current-page-container {
            background-color: #91aadc;
            font-weight: bold;
        }

        /* Đổi màu ô << < */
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

        /* Hiển thị ... */
        th,
        td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        td {
            word-wrap: break-word;
            /* Hết tràn khung */
            max-width: 100px;
            /* Thay đổi giá trị max-width tùy theo nhu cầu của bạn */
        }

        /* Hiển thị khi không hover... */
        td:hover {
            overflow: visible !important;
            white-space: normal !important;
            text-overflow: unset !important;
            /* Hết tràn khung */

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
            <b style="border-right: 1px solid #e0e0e0; margin-top:5px; margin-right: 8px; padding-right: 10px;">Xin chào Quản Lý</b>
        </div>
    </div>
    <div class="container">
        <div class="list" style="font-size: 19px; background-color: #f5f5f5;">
            <div style="height: 40px"></div>
        </div>

        <p style="width: 150px; margin-top: -35px; margin-left: 40px; font-size: 17px;">Lập phiếu nhập kho</p>
        <div id="search" class="search" style="margin-right: 50px; margin:-13px 40px -32px;">

            <!-- <button onclick="exportXML()">XML出力</button> -->
            <!-- <button id="exportXMLButton" style="cursor: pointer; padding-top: 10px;">XML</button> -->

            <form class="d-flex search" action="" method="POST" style=" height: 35px; border: 1px solid white;">
                    <input name="key" type="text" placeholder="Tìm kiếm Mã lọc đơn hàng" style=" height:32px; color: black; text-indent: 10px; padding: 0px 75px 0px 0px; border: 1px solid black;" />
                    <button type="submit" style="border: none; background: white;">
                        <i class="fa-solid fa-magnifying-glass" style="color: #b1b1b1; margin-right: 18px;"></i>
                    </button>
                </form>
            <!--<input type="search" class="search-input" placeholder="キーワード" style="padding: 10px 10px;">
                <i class="fa-solid fa-magnifying-glass"></i>-->
            <!-- Add id attribute to the search input -->
            <!-- <input type="search" class="search-input" id="searchInput" placeholder="キーワード" style="padding: 8px 10px; width:300px; ">
                Add an event listener for the search icon
                <i class="fa-solid fa-magnifying-glass" id="searchIcon" style="color: #b3b3b3"></i> -->

        </div>
        <table style="color: #6b6b6b; margin-bottom: 30px;">
            <tr>
                <th>Mã lọc đơn hàng theo khu vực</th>
                <th>Xem đơn hàng</th>
                <th>Trạng Thái</th>

            </tr>
            <tr>
                <?php
                /*trên phân trang 3 user đã hiện thực
                $sql = "SELECT * FROM shipper WHERE Deleted = 0";*/
                $p->xuatPhieuKho($sql);

                ?>
        </table>
        



    </div>
    <?php
        include("footer.php");
    ?>
</body>

</html>