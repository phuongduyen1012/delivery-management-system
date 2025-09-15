<?php
include("class/clstmdt1.php");
$p = new admin();

// Lấy maLo từ URL
$maLo = isset($_GET['maLoHang']) ? $_GET['maLoHang'] : '';

$phuong_list = array('Phường 1', 'Phường 2', 'Phường 3', 'Phường 4', 'Phường 5', 'Phường 6', 'Phường 7', 'Phường 8',
 'Phường 9', 'Phường 10', 'Phường 11', 'Phường 12', 'Phường 13', 'Phường 14', 'Phường 15', 'Phường 16', 'Phường 17');

$insertSuccess = false;

// Kiểm tra xem nút "Lập đơn hàng theo khu vực" được nhấn hay không
if(isset($_POST['lapPhieuNhapKho'])) {
    $phuong_list1 = $phuong_list;
    $phuong_shipper_mapping = array(
        'Phường 1' => 'sp01',
        'Phường 2' => 'sp02',
        'Phường 3' => 'sp03',
        'Phường 4' => 'sp04',
        'Phường 5' => 'sp05',
        'Phường 6' => 'sp06',
        'Phường 7' => 'sp07',
        'Phường 8' => 'sp08',
        'Phường 9' => 'sp09',
        'Phường 10' => 'sp10',
        'Phường 11' => 'sp11',
        'Phường 12' => 'sp12',
        'Phường 13' => 'sp13',
        'Phường 14' => 'sp14',
        'Phường 15' => 'sp15',
        'Phường 16' => 'sp16',
        'Phường 17' => 'sp17',
    );

    // Get the highest current maLocLoHang
    $sql_max = "SELECT MAX(maLocLoHang) as maxLocLoHang FROM locdonhangtheokhuvuc";
    $result_max = mysqli_query($p->connect(), $sql_max);
    $row_max = mysqli_fetch_assoc($result_max);
    $maxLocLoHang = $row_max['maxLocLoHang'];
    
    // Extract the numeric part of the maxLocLoHang and increment it
    $nextNumber = (int)substr($maxLocLoHang, -2) + 1;
    $nextLocLoHang = 'LocLoHang' . sprintf('%02d', $nextNumber);

    foreach ($phuong_list1 as $phuong) {
        $sql_check = "SELECT COUNT(*) AS count FROM donhang WHERE maLo = '$maLo' AND diaChiKH LIKE '%$phuong%'";
        $result = mysqli_query($p->connect(), $sql_check);
        
        if (!$result) {
            echo "Error: " . mysqli_error($p->connect());
            continue;
        }

        $row = mysqli_fetch_assoc($result);
        $soLuongDonHang = $row['count'];

        if($soLuongDonHang > 0) {
            // Use the calculated nextLocLoHang
            $maLocLoHang = $nextLocLoHang;

            $maShipper = isset($phuong_shipper_mapping[$phuong]) ? $phuong_shipper_mapping[$phuong] : '';
            $thoiGian = date("Y-m-d");

            $sql_insert = "INSERT INTO `locdonhangtheokhuvuc` (`maLocLoHang`, `maLoHang`, `thoiGian`, `Phuong`, `tinhTrang`, `maShipper`) 
                            VALUES ('$maLocLoHang', '$maLo', '$thoiGian', '$phuong', '', '$maShipper')";

            $insertResult = mysqli_query($p->connect(), $sql_insert);

            if($insertResult) {
                $insertSuccess = true;
                // Increment for next use
                $nextNumber++;
                $nextLocLoHang = 'LocLoHang' . sprintf('%02d', $nextNumber);
            } else {
                echo "Insert Error: " . mysqli_error($p->connect());
            }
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
    <link rel="stylesheet" href="css/trangchu.css">
    <link rel="stylesheet" href="./css/styles.css">

    <!-- <link rel="stylesheet" href="TrangEdit.php"> -->
    <!-- <link rel="stylesheet" href="TrangCopy.php"> -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" />

    <title>Lọc Đơn Hàng</title>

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
        <!-- <b style="border-right: 1px solid #e0e0e0; margin-top:5px; margin-right: 8px; padding-right: 10px;">Lọc Đơn Hàng Theo Khu Vực Của Lô Hàng <?php echo $maLo; ?></b> -->
        </div>
    </div>
    <div class="container">
        <div class="list" style="font-size: 19px; background-color: #f5f5f5;">
            <div style="height: 40px"></div>
        </div>
         <p style="width: 500px; margin-top: -30px; margin-left: 40px; font-size: 17px;">Lọc Đơn Hàng Theo Khu Vực Của Lô Hàng <?php echo $maLo; ?></p>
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
        <?php
        // Loop qua từng phường để tạo câu SQL và hiển thị dữ liệu
        foreach ($phuong_list as $phuong) {
            // Tạo câu SQL
            $sql = "SELECT * FROM donhang WHERE maLo = '$maLo' AND diaChiKH LIKE '%$phuong%'";
            // Thực thi câu lệnh SQL
            $result = mysqli_query($p->connect(), $sql);
            // Kiểm tra xem số lượng dòng trả về có lớn hơn 0 không
            if (mysqli_num_rows($result) > 0) {
                // Nếu có dữ liệu, hiển thị tiêu đề phường
                echo "<h2>$phuong</h2>";
                // Hiển thị dữ liệu
                echo "<table>";
                echo "<tr><th>Mã đơn hàng</th><th>Ngày đặt hàng</th><th>Tên sản phẩm</th><th>Ưu tiên</th><th>Số lượng</th><th>Giá</th><th>Địa chỉ khách hàng</th><th>Địa chỉ shop</th><th>Trạng thái</th><th>Mã lô</th></tr>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['maDonHang'] . "</td>";
                    echo "<td>" . $row['ngayDatHang'] . "</td>";
                    echo "<td>" . $row['tenSanPham'] . "</td>";
                    echo "<td>" . $row['uuTien'] . "</td>";
                    echo "<td>" . $row['soLuong'] . "</td>";
                    echo "<td>" . $row['gia'] . "</td>";
                    echo "<td>" . $row['diaChiKH'] . "</td>";
                    echo "<td>" . $row['diaChiShop'] . "</td>";
                    echo "<td>" . $row['trangThai'] . "</td>";
                    echo "<td>" . $row['maLo'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
        }
        ?>

    <form method="POST">
        <!-- Thêm input ẩn để chứa mã lô -->
        <input type="hidden" name="maLo" value="<?php echo $maLo; ?>">
        <!-- Nút "Lập phiếu nhập kho" -->
        <button type="submit" name="lapPhieuNhapKho">Lập đơn hàng theo khu vực</button>
    </form>
    <?php if($insertSuccess): ?>
    <script>
            alert("lọc lô hàng <?php echo $maLo; ?>! thành công");
            window.location.href = 'xemlohang.php'; // Quay về trang chủ
        </script>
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
            <!-- << < -->
            <div class="pagination-left">
                <i class="fa-solid fa-angle-left" style="font-size: 14px;"></i>
            </div>
            <div class="pagination-one">
                <i class="fa-solid fa-angles-left" style="font-size: 14px;"></i>
            </div>
        </div>

    


    </div>
    <?php
        include("footer.php");
    ?>
</body>

</html>
