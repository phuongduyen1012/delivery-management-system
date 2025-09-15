<?php
include("class/clstmdt1.php");
$p = new admin();

// Lấy maLo từ URL
$maLo = isset($_GET['maLoHang']) ? $_GET['maLoHang'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['lapPhieuycbt'])) {
    // Kiểm tra nếu ít nhất một ghi chú đã được nhập
    $atLeastOneNoteEntered = false;
    foreach ($_POST['lyDo'] as $lyDo) {
        if (!empty($lyDo)) {
            $atLeastOneNoteEntered = true;
            break;
        }
    }

    if ($atLeastOneNoteEntered) {
        // Generate new maBBKK
        $result = mysqli_query($p->connect(), "SELECT MAX(maBBKK) AS maxBBKK FROM bbkk");
        $row = mysqli_fetch_assoc($result);
        $maxBBKK = $row['maxBBKK'];

        if ($maxBBKK) {
            $newBBKKNumber = (int)substr($maxBBKK, 6) + 1;
            $maBBKK = 'maBBKK' . str_pad($newBBKKNumber, 2, '0', STR_PAD_LEFT);
        } else {
            $maBBKK = 'maBBKK01';
        }

        // Get current date
        $ngayKK = date('Y-m-d');
        $tenNhanVien = 'Hàn Quốc';

        // Insert new record into bbKK table
        $insertSql = "INSERT INTO `giaohang`.`bbkk` (`maBBKK`, `maLoHang`, `ngayKK`, `tenNhanVien`) 
                      VALUES ('$maBBKK', '$maLo', '$ngayKK', '$tenNhanVien')";

        if (mysqli_query($p->connect(), $insertSql)) {
            $lyDo = isset($_POST['lyDo']) ? $_POST['lyDo'] : '';
            // $updateLoHangSql = "UPDATE `giaohang`.`lohang` SET `bienBangBoiThuong` = 'Đã Lập Phiếu' WHERE `maLoHang` = '$maLo'";
            // if (!mysqli_query($p->connect(), $updateLoHangSql)) {
            //     echo '<script>alert("Có lỗi xảy ra khi cập nhật bảng lohang: ' . mysqli_error($p->connect()) . '");</script>';
            // }

            // Insert into ctbbkk table for each entered lyDo
            foreach ($_POST['lyDo'] as $index => $lyDo) {
                $maDonHang = $_POST['maDonHang'][$index];
                if (!empty($lyDo)) {
                    // Generate new maCTBBKK
                    $result = mysqli_query($p->connect(), "SELECT MAX(maCTBBKK) AS maxCTBBKK FROM ctbbkk");
                    $row = mysqli_fetch_assoc($result);
                    $maxCTBBKK = $row['maxCTBBKK'];

                    if ($maxCTBBKK) {
                        $newCTBBKKNumber = (int)substr($maxCTBBKK, 7) + 1;
                        $maCTBBKK = 'maCTBBKK' . str_pad($newCTBBKKNumber, 2, '0', STR_PAD_LEFT);
                    } else {
                        $maCTBBKK = 'maCTBBKK01';
                    }

                    // Insert new record into ctbbkk table
                    $insertCTBBKK = "INSERT INTO `giaohang`.`ctbbkk` (`maCTBBKK`, `maBBKK`, `maDonHang`, `lyDo`) 
                                     VALUES ('$maCTBBKK', '$maBBKK', '$maDonHang', '$lyDo')";
                    if (!mysqli_query($p->connect(), $insertCTBBKK)) {
                        echo '<script>alert("Có lỗi xảy ra khi thêm vào bảng ctbbkk: ' . mysqli_error($p->connect()) . '");</script>';
                    }
                }
            }
            // Redirect or show success message
            echo '<script>alert("Lập phiếu yêu cầu bồi thường thành công!"); window.location.href = "trangchu.php?maLoHang='.$maLo.'";</script>';
        } else {
            // Handle error
            echo '<script>alert("Có lỗi xảy ra: ' . mysqli_error($p->connect()) . '");</script>';
        }
    } else {
        // Nếu không có ghi chú nào được nhập
        echo '<script>alert("Vui lòng nhập ít nhất một ghi chú!");</script>';
    }
}

// Modify your SQL query to retrieve all records without pagination
$sql = "SELECT maDonHang, ngayDatHang, tenSanPham, uTien, soLuong, gia, diaChiKH, diaChiShop, trangThai, maLo 
FROM donhang 
WHERE maLo='$maLo' ORDER BY maDonHang DESC";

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
            /* Loại bỏ đường viền */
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
    <div class="heading">

        <div class="user" style="font-size: 30px; color: #777777;">
            <b style="border-right: 1px solid #e0e0e0; margin-top:5px; margin-right: 8px; padding-right: 10px;">Xin chào Quản Lý</b>
        </div>
    </div>
    <div class="container">
        <div class="list" style="font-size: 19px; background-color: #f5f5f5;">
            <div style="height: 40px"></div>
        </div>

        <p style="width: 150px; margin-bottom: -55px; margin-left: 40px; font-size: 17px;">Danh sách Đơn Hàng</p>
        <div id="search" class="search" style="margin-right: 50px; margin:-13px 40px -32px;">

            <form class="d-flex search" action="timkiemdonhang.php?maDonHang='.$maDonHang.'" method="POST" style=" height: 35px; border: 1px solid white;">
                <input name="key" type="text" placeholder="Tìm kiếm..." style=" height:32px; color: black; text-indent: 10px; padding: 0px 75px 0px 0px; border: 1px solid black;" />
                <button type="submit" style="border: none; background: white;">
                    <i class="fa-solid fa-magnifying-glass" style="color: #b1b1b1; margin-right: 18px;"></i>
                </button>
            </form>
        </div>
        <form method="POST">
            <table>
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Ngày đặt hàng</th>
                    <th>Tên sản phẩm</th>
                    <th>Ưu tiên</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Địa chỉ khách hàng</th>
                    <th>Địa chỉ shop</th>
                    <th>Trạng thái</th>
                    <th>Mã lô</th>
                    <th>Lý Do</th>
                </tr>
                <?php
                // Output each row with input fields for lyDo and maDonHang
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['maDonHang']}</td>
                        <td>{$row['ngayDatHang']}</td>
                        <td>{$row['tenSanPham']}</td>
                        <td>{$row['uTien']}</td>
                        <td>{$row['soLuong']}</td>
                        <td>{$row['gia']}</td>
                        <td>{$row['diaChiKH']}</td>
                        <td>{$row['diaChiShop']}</td>
                        <td>{$row['trangThai']}</td>
                        <td>{$row['maLo']}</td>
                        <td>
                            <input type='hidden' name='maDonHang[]' value='{$row['maDonHang']}'>
                            <input type='text' name='lyDo[]' placeholder='Nhập lý do'>
                        </td>
                    </tr>";
                }
                ?>
            </table>
            <button type="submit" name="lapPhieuycbt">Lập phiếu yêu cầu bồi thường</button>
        </form>
    </div>
</body>

</html>
