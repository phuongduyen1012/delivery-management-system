<?php
include("class/clstmdt.php");
$p = new admin();

// Handle deletion of a user
if (isset($_REQUEST['delete'])) {
    $delete = $_REQUEST['delete'];
    $p->deleteUser($delete);
}

// Set the number of users per page
$usersPerPage = 5;

// Get the current page from the URL parameter
$current_page = isset($_GET['page']) ? $_GET['page'] : 1;

// Check if a search keyword is provided
$searchKeyword = isset($_GET['key']) ? $_GET['key'] : '';

// Build the base SQL query
$baseSql = "SELECT * FROM shipper WHERE Deleted = 0";

// Add search condition if a keyword is provided
if ($searchKeyword != '') {
    $baseSql .= " AND maShipper LIKE '%" . mysqli_real_escape_string($p->connect(), $searchKeyword) . "%'";
}

// Retrieve total number of users for pagination
$totalUsers = mysqli_num_rows(mysqli_query($p->connect(), $baseSql));

// Calculate total pages only if there are users
$totalPages = ($totalUsers > 0) ? ceil($totalUsers / $usersPerPage) : 0;

// Calculate the offset for the SQL query
$offset = ($current_page - 1) * $usersPerPage;

// Modify the SQL query to include LIMIT and OFFSET for pagination
$sql = $baseSql . " ORDER BY UpdDt DESC LIMIT $offset, $usersPerPage";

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
            color: black;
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
            <b style="border-right: 1px solid #e0e0e0; margin-top:5px; margin-right: 8px; padding-right: 10px; color: black;">Xin chào Quản Lý</b>
            <button id="addButton" style="padding-top: 10px; padding-bottom: 3px; cursor: pointer;">
                <i class="fa-solid fa-plus-square" style="color: white; margin-left: -15px; margin-right: -3px; padding-top: 6px; position: relative; top: -5px;">
                <span style="font-family: 'Times New Roman', Times, serif;">Thêm shipper</span></i>
            </button>
        </div>
    </div>
    <div class="container">
        <div class="list" style="font-size: 19px; background-color: #f5f5f5;">
            <div style="height: 40px"></div>
        </div>

        <p style="width: 150px; margin-bottom: -33px; margin-top: -30px; margin-left: 40px; font-size: 17px;">Danh sách Shipper</p>
        <div id="search" class="search" style="margin-right: 50px; margin: 10px 40px -32px;">
        <form class="d-flex search" action="TrangChu.php" method="GET" style=" height: 35px; border: 1px solid white;">
    <input name="key" type="text" placeholder="Tìm kiếm theo ID shipper" style=" height:32px; color: black; text-indent: 10px; padding: 0px 75px 0px 0px; border: 1px solid black;" value="<?php echo isset($_GET['key']) ? htmlspecialchars($_GET['key']) : ''; ?>" />
    <button type="submit" style="border: none; background: white;">
        <i class="fa-solid fa-magnifying-glass" style="color: #b1b1b1; margin-right: 18px;"></i>
    </button>
</form>

    </div>
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table style="color: #6b6b6b; margin-bottom: 30px;">
            <tr>
                <th></th>
                <th>Tính Lương</th>
                <th>ID Shipper</th>
                <th>Tên Shipper</th>
                <th>Số điện thoại</th>
                <th>Email</th>
                <th>Địa chỉ</th>
                <th>Giới tính</th>
                <th>Khu vực phụ trách</th>
                <th>Password</th>
            </tr>
            <tr>
                <?php $p->xuatUser($sql); ?>
            </tr>
        </table>
    <?php else: ?>
        <p style="text-align: center; color: red; font-size: 18px; margin-top: 20px;">Shipper bạn nhập không tồn tại</p>
    <?php endif; ?>
        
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
                            echo '<a href="TrangChu.php?page=' . $i . '">' . $i . '</a>';
                        }
                        echo '</div>';
                    }
                } elseif ($current_page == $totalPages - 1 || $current_page == $totalPages) { // Trang cuối 2
                    if ($i >= 1 && $i <= 2 || $i >= $totalPages - 1 && $i <= $totalPages) {
                        echo '<div class="pagination-child ' . ($i == $current_page ? 'current-page-container' : '') . '" >';
                        if ($i == $current_page) {
                            echo '<span class="current-page">' . $i . '</span>';
                        } else {
                            echo '<a href="TrangChu.php?page=' . $i . '">' . $i . '</a>';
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
                            echo '<a href="TrangChu.php?page=' . $i . '">' . $i . '</a>';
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
                window.location.href = 'TrangChu.php?page=1';
            });

            // >>
            document.querySelector('.fa-solid.fa-angles-right').addEventListener('click', function() {
                // Chuyển hướng đến trang cuối cùng
                window.location.href = 'TrangChu.php?page=<?php echo $totalPages; ?>';
            });

            // Hàm chuyển trang
            function navigatePage(page) {
                // Kiểm tra xem trang có nằm trong tổng số trang không
                if (page >= 1 && page <= <?php echo $totalPages; ?>) {
                    // Chuyển hướng đến trang được chỉ định
                    window.location.href = 'TrangChu.php?page=' + page;
                }
            }


            //Nút add
            document.getElementById('addButton').addEventListener('click', function() {
                window.location.href = 'TrangAdd.php';
            }); // icon chỉnh sửa(pen) var
            editIcons = document.querySelectorAll('.iconEdit');
            editIcons.forEach(function(icon) {
                icon.addEventListener('click', function() {
                    var maShipper = icon.getAttribute('data-userid');
                    window.location.href = 'TrangEdit.php?maShipper=' + maShipper;
                });
            }); 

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