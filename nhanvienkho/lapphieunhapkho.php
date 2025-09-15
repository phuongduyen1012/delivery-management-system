<?php
include("class/clstmdt1.php");
$p = new admin();

// Lấy maLo từ URL
$maLo = isset($_GET['maLoHang']) ? $_GET['maLoHang'] : '';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['lapPhieuNhapKho'])) {
    // Cập nhật trạng thái của đơn hàng và mã lô tương ứng
    $sql = "UPDATE `donhang` AS dh
            JOIN `lohang` AS lh ON dh.maLo = lh.maLoHang
            SET dh.`trangThai` = 'Đang ở kho', lh.`trangthai` = '1'
            WHERE dh.`maLo` = '$maLo'";

    // Thực thi câu lệnh SQL
    if (mysqli_query($p->connect(), $sql)) {
        // Redirect hoặc hiển thị thông báo thành công
        echo '<script>alert("Cập nhật trạng thái thành công!");</script>';
        echo '<script>window.location.href = "locdonhangtheokhuvuc.php?maLoHang='.$maLo.'";</script>';
    } else {
        // Xử lý khi thất bại
        echo "Có lỗi xảy ra: " . mysqli_error($p->connect());
    }
}



// Set the number of users per page
$usersPerPage = 5;

// Get the current page from the URL parameter
$current_page = isset($_GET['page']) ? $_GET['page'] : 1;

// Retrieve total number of users for pagination
$totalUsers = mysqli_num_rows(mysqli_query($p->connect(), "SELECT maDonHang, ngayDatHang, tenSanPham, uTien, soLuong, gia, diaChiKH, diaChiShop, trangThai, maLo 
FROM donhang 
WHERE  maLo='$maLo'"));

// Calculate total pages only if there are users
$totalPages = ($totalUsers > 0) ? ceil($totalUsers / $usersPerPage) : 0;

// Calculate the offset for the SQL query
$offset = ($current_page - 1) * $usersPerPage;

// Modify your SQL query to include LIMIT and OFFSET for pagination
// Sắp xếp dữ liệu giảm dần (mới - cũ) theo UpdDt
$sql = "SELECT maDonHang, ngayDatHang, tenSanPham, uTien, soLuong, sDT, tenKH,  gia, diaChiKH, diaChiShop, trangThai, maLo 
FROM donhang 
WHERE maLo='$maLo' ORDER BY maDonHang DESC LIMIT  $offset, $usersPerPage";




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

    <!-- <link rel="stylesheet" href="TrangEdit.php"> -->
    <!-- <link rel="stylesheet" href="TrangCopy.php"> -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" />

    <title>Lập Phiếu Nhập Kho</title>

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

        <p style="width: 150px; margin-top: -30px; margin-left: 40px; font-size: 17px;">Danh sách Đơn Hàng</p>
        <div id="search" class="search" style="margin-right: 50px; margin:-13px 40px -32px;">

            <!-- <button onclick="exportXML()">XML出力</button> -->
            <!-- <button id="exportXMLButton" style="cursor: pointer; padding-top: 10px;">XML</button> -->


            <form class="d-flex search" action="timkiemdonhang.php?maDonHang='.$maDonHang.'" method="POST" style=" height: 35px; border: 1px solid white;">
                <!-- <input name="key" type="text" placeholder="Tìm kiếm..." style=" height:32px; color: black; text-indent: 10px; padding: 0px 75px 0px 0px; border: 1px solid black;" />
                <button type="submit" style="border: none; background: white;">
                    <i class="fa-solid fa-magnifying-glass" style="color: #b1b1b1; margin-right: 18px;"></i>
                </button> -->
            </form>
            
            <!--<input type="search" class="search-input" placeholder="キーワード" style="padding: 10px 10px;">
                <i class="fa-solid fa-magnifying-glass"></i>-->
            <!-- Add id attribute to the search input -->
            <!-- <input type="search" class="search-input" id="searchInput" placeholder="キーワード" style="padding: 8px 10px; width:300px; ">
                Add an event listener for the search icon
                <i class="fa-solid fa-magnifying-glass" id="searchIcon" style="color: #b3b3b3"></i> -->

        </div>
        <table>
        <tr>
            <th>Mã đơn hàng</th>
            <th>Ngày đặt hàng</th>
            <th>Số điện thoại</th>
            <th>Tên KH</th>
            <th>Tên sản phẩm</th>
            <th>Ưu tiên</th>
            <th>Số lượng</th>
            <th>Giá</th>
            <th>Địa chỉ khách hàng</th>
            <th>Địa chỉ shop</th>
            <th>Trạng thái</th>
            <th>Mã lô</th>
        </tr>
        <?php
        $p->xuatDonHang1($sql);
        ?>
        
    </table>
    <form method="POST">
        <!-- Thêm input ẩn để chứa mã lô -->
        <input type="hidden" name="maLo" value="<?php echo $maLo; ?>">
        <!-- Nút "Lập phiếu nhập kho" -->
        <button type="submit" name="lapPhieuNhapKho">Lập phiếu nhập kho</button>
    </form>
        <!-- Phân trang 2 -->
        <!-- >> > -->
        <div class="pagination" style="margin-right: 70px;">
            <div class="pagination-four">
                <i class="fa-solid fa-angles-right" style="font-size: 14px;"></i>
            </div>
            <div class="pagination-right">
                <i class="fa-solid fa-angle-right" style="font-size: 14px;"></i>
            </div>
            <?php
            $maxPagesToShow = 5; // Số lượng trang để hiển thị trong thanh phân trang
            $ellipsisShown = false; // Biến để theo dõi xem "..." đã được hiển thị chưa

            // Hiển thị các liên kết phân trang
            for ($i = $totalPages; $i >= 1; $i--) {
                if ($current_page == $totalPages - 2) { // Trang cuối 1
                    if ($i >= $totalPages - 3 && $i <= $totalPages) {
                        echo '<div class="pagination-child ' . ($i == $current_page ? 'current-page-container' : '') . '" >';
                        if ($i == $current_page) {
                            echo '<span class="current-page">' . $i . '</span>';
                        } else {
                            echo '<a href=" lapphieunhapkho.php?page=' . $i . '">' . $i . '</a>';
                        }
                        echo '</div>';
                    }
                } elseif ($current_page == $totalPages - 1 || $current_page == $totalPages) { // Trang cuối 2
                    if ($i >= 1 && $i <= 2 || $i >= $totalPages - 1 && $i <= $totalPages) {
                        echo '<div class="pagination-child ' . ($i == $current_page ? 'current-page-container' : '') . '" >';
                        if ($i == $current_page) {
                            echo '<span class="current-page">' . $i . '</span>';
                        } else {
                            echo '<a href="lapphieunhapkho.php?page=' . $i . '&maLoHang=' . $maLo . '">' . $i . '</a>';
                        }
                        echo '</div>';
                    } else if (!$ellipsisShown && ($i == $current_page - 2 || $i == $totalPages - 2)) {
                        echo '<div class="pagination-child">...</div>';
                        $ellipsisShown = true;
                    }
                }
                // elseif ($current_page == $totalPages) { // Trang cuối 3
                //     if ($i >= 1 && $i <= 2 || $i >= $totalPages - 1 && $i <= $totalPages) {
                //         echo '<div class="pagination-child ' . ($i == $current_page ? 'current-page-container' : '') . '" >';
                //         if ($i == $current_page) {
                //             echo '<span class="current-page">' . $i . '</span>';
                //         } else {
                //             echo '<a href="TrangChu.php?page=' . $i . '">' . $i . '</a>';
                //         }
                //         echo '</div>';
                //     }
                // } Trang cuối chưa có ...: 1 2 7 8
                else {
                    // Các trang không thuộc trang cuối 1, trang cuối 2 hoặc trang cuối 3 sẽ hiển thị bình thường
                    if ($i == $current_page || $i == $current_page + 1 || $i == $totalPages || $i == $totalPages - 1) {
                        echo '<div class="pagination-child ' . ($i == $current_page ? 'current-page-container' : '') . '" >';
                        if ($i == $current_page) {
                            echo '<span class="current-page">' . $i . '</span>';
                        } else {
                            echo '<a href="lapphieunhapkho.php?page=' . $i . '&maLoHang=' . $maLo . '">' . $i . '</a>';

                        }
                        echo '</div>';
                    } else if (!$ellipsisShown && ($i == $current_page + 2 || $i == $totalPages - 2)) {
                        echo '<div class="pagination-child">...</div>';
                        $ellipsisShown = true;
                    }
                }
            }


            ?>
            <!-- << < -->
            <div class="pagination-left">
                <i class="fa-solid fa-angle-left" style="font-size: 14px;"></i>
            </div>
            <div class="pagination-one">
                <i class="fa-solid fa-angles-left" style="font-size: 14px;"></i>
            </div>
        </div>

        <script>
            // Kiểm tra và thêm/xóa lớp 'pagination-left-disabled' cho nút chuyển đến trang trước khi load trang
            window.addEventListener('load', function() {
                checkFirstPage();
                checkLastPage(); // Thêm hàm kiểm tra trang cuối cùng
            });

            // Hàm kiểm tra và điều chỉnh trạng thái phân trang khi ở trang đầu tiên
            function checkFirstPage() {
                if (<?php echo $current_page; ?> == 1) {
                    document.querySelector('.pagination-left').classList.add('pagination-left-disabled'); // Thêm lớp mới
                    document.querySelector('.pagination-one').classList.add('pagination-one-disabled'); // Thêm lớp mới
                }
            }




            // Hàm kiểm tra và điều chỉnh trạng thái phân trang khi ở trang cuối cùng
            function checkLastPage() {
                if (<?php echo $current_page; ?> == <?php echo $totalPages; ?>) {
                    document.querySelector('.pagination-four').classList.add('pagination-four-disabled'); // Thêm lớp mới
                    document.querySelector('.pagination-right').classList.add('pagination-right-disabled'); // Thêm lớp mới
                }
            }

            // (Next Page)
            document.querySelector('.pagination-right').addEventListener('click', function() {
                navigatePage(<?php echo $current_page + 1; ?>);
            });

            // (Previous Page)
            document.querySelector('.pagination-left').addEventListener('click', function() {
                if (<?php echo $current_page; ?> > 1) {
                    navigatePage(<?php echo $current_page - 1; ?>);
                }
            });

            // <<
            document.querySelector('.fa-solid.fa-angles-left').addEventListener('click', function() {
                // Chuyển hướng đến trang đầu tiên
                window.location.href = 'lapphieunhapkho.php?page=1';
            });

            // >>
            document.querySelector('.fa-solid.fa-angles-right').addEventListener('click', function() {
                // Chuyển hướng đến trang cuối cùng
                window.location.href = 'lapphieunhapkho.php?page=<?php echo $totalPages; ?>';
            });

            // Hàm chuyển trang
            function navigatePage(page) {
                // Kiểm tra xem trang có nằm trong tổng số trang không
                if (page >= 1 && page <= <?php echo $totalPages; ?>) {
                    // Chuyển hướng đến trang được chỉ định
                    window.location.href = 'lapphieunhapkho.php?page=' + page;
                }
            }
            //XML
            document.getElementById('exportXMLButton').addEventListener('click', function() {
                window.location.href = 'export_xml.php';
            });
        </script>



    </div>
    <?php
        include("footer.php");
    ?>
</body>

</html>
