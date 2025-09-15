<?php
include("class/clstmdt.php");
$p = new admin();
?>

<?php
if (isset($_REQUEST['maShipper'])) {
    // $maShipper = decodeID($_REQUEST['maShipper']); Làm xong mở
    $maShipper = $_REQUEST['maShipper'];

    $sql = "SELECT * FROM shipper WHERE maShipper = '$maShipper'";
    $p->connect();
    // Kiểm tra lỗi sau khi thực hiện truy vấn SQL

    $result = mysqli_query($p->connect(), $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $userData = mysqli_fetch_assoc($result);

        $maShipper = $userData['maShipper'];

        $tenShipper = $userData['tenShipper'];
        $sDT = $userData['sDT'];
        $email = $userData['email'];
        $diaChi = $userData['diaChi'];
        $gioiTinh = $userData['gioiTinh'];
        $khuVucPhuTrach = $userData['khuVucPhuTrach'];
        $password = $userData['password'];
        $password = $userData['password'];
        $password = $userData['password'];


        
    }
}
            // Đảm bảo đã bao gồm clstmdt.php và định nghĩa lớp admin

            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nut'])) {
                switch ($_POST['nut']) {
                    case 'Lưu':
                        // Kiểm tra và vệ sinh đầu vào của người dùng
                        $maShipper = $_POST['idcansua']; // Bạn có thể sử dụng POST trực tiếp ở đây
                        $lyDo = mysqli_real_escape_string($p->connect(), $_POST['txtCB']); // Lấy dữ liệu từ trường lý do cảnh báo
                        $thoiGian = date('Y-m-d'); // Lấy thời gian hiện tại bao gồm ngày tháng năm giờ phút giây
            
                        // Chuẩn bị câu lệnh SQL chèn dữ liệu vào bảng canhbao
                        $insertCanhBaoSql = "INSERT INTO canhbao (maShipper, lyDo, thoiGian) VALUES ('$maShipper', '$lyDo', '$thoiGian')";
            
                        // Thực thi câu lệnh INSERT
                        $resultInsert = mysqli_query($p->connect(), $insertCanhBaoSql);
            
                        // Kiểm tra kết quả và xử lý lỗi (nếu có)
                        if ($resultInsert) {
                            // Nếu chèn dữ liệu thành công, hiển thị thông báo và chuyển hướng về trang chủ
                            echo '<meta charset="UTF-8">';
                            echo '<script>alert("Cảnh báo đã được thêm vào!"); window.location.href = "TrangChu.php";</script>';
                            exit;
                        } else {
                            // Nếu có lỗi, hiển thị thông báo lỗi
                            echo "Lỗi khi thêm cảnh báo: " . mysqli_error($p->connect());
                        }
                        break;
                }
            }
            
            
?>

<script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("nutClose").addEventListener("click", function(event) {
                // Ngăn chặn hành động mặc định của nút
                event.preventDefault();
                // Hiển thị hộp thoại xác nhận
                var confirmation = confirm('Bạn có chắc chắn muốn đóng nó không?');
                if (confirmation) {
                    // Nếu người dùng chọn OK, quay lại trang chính
                    window.location = 'TrangChu.php';
                }

            });
        });
    </script>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="./css/trangadd.css">

    <!-- link Icon -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" />

    <!-- CALENDAR 1 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- icon CALENDAR -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" />

    <title>Cảnh báo</title>

    <style>
        .btnCancel {
            padding: 3.5px 9px;
            margin-top: 15px;
            border: none;
            font-size: 1.1em;
        }

        .btnSave {
            padding: 3.5px 9px;
            margin-top: 15px;
            border: none;
            font-size: 1.1em;
            

        }

        .knot .btnSave {
            margin-right: 80px;
            margin-left: 5px;
            background-color: #1b91ad;
            color: white;
        }

        .knot .btnCancel {
            background-color: #626262;
            color: white;
        }

        #txtbirthDate {
            width: 150px;
            /* Độ rộng của trường input */
            padding: 8px;
            /* Độ dày của khu vực nhập liệu */
            border: 1px solid #696969;
            /* Viền */
        }

        .dateAfter,
        .inp-dateAfter {
            flex: 34% 0 0;
            margin-left: 24px;
            /* Đẩy sang lề phải */
            color: black;
        }

        .dateFirst,
        .inp-dateFirst {
            color: black;
        }

        .knot {
            margin-right: -55px;
        }

        input[type="radio"] {
            transform: scale(1.3);
            /* lidateInput */
            /* Tăng kích thước lên 1.5 lần */
            margin-right: 5px;
            /* Để giữ khoảng cách giữa nút radio và nhãn */
        }
        input[readonly] {
            background-color: #f2f2f2; /* Màu nền xám nhạt */
            color: #000000; /* Màu chữ xám */
        }
    </style>

</head>

<body>
    <div class="container" style="width: 60%;
    height: auto;
    margin-left: 8px;
    border: none;
    margin-top: -130px;
    border-bottom: 1px solid #e0e0e0;">
        <div class="heading1" style="
    padding: 10px 0 10px 5px;
    border-bottom: 1px solid #e0e0e0; margin-bottom: 10px;">
            <h2 style="color: #000000;">Ghi nhận đánh giá nhân viên</h2>
        </div>
        <div>
        <form method="post" enctype="multipart/form-data" name="form1" id="form1" onsubmit="return validateForm()">
            <!-- Text để xem ID của user đang sửa -->
            <input type="hidden" name="idcansua" id="idcansua" value="<?php echo $maShipper; ?>"></td>
            <div class="main">

                <div class="form-row">
                    <label for="">Mã Shipper</label> <br>
                    <label for="" style="padding-left:10px;" id='txtmaShipper'>
                        <?php echo isset($maShipper) ? $maShipper : ''; ?>
                    </label> <br>
                </div>
                <div class="form-row">
                    <label for="">Tên shipper</label>
                    <input type="text" placeholder="Nhập tên shipper" name="txttenShipper" id="txttenShipper" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;" 
                        value="<?php echo isset($tenShipper) ? $tenShipper : ''; ?>"readonly>
                    <!-- <span id="txtuserNameError" style="color: red;"></span> -->
                </div>

                <div class="form-row">
                    <label for="">Số điện thoại</label>
                    <input type="number" placeholder="Nhập số điện thoại" name="txtsdt" id="txtsdt" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;" value="<?php echo isset($sDT) ? $sDT : ''; ?>" readonly>
                    <!-- <span id="txtuserNameError" style="color: red;"></span> -->
                </div>

                <div class="form-row">
                    <label for="">Email</label>
                    <input type="text" placeholder="Nhập email" name="txtmail" id="txtmail" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;" oninput="validateInput('txtmail')" value="<?php echo isset($email) ? $email : ''; ?>"readonly>
                    <span id="txtmailError" style="color: red;"></span>
                </div>

                <div class="form-row">
                    <label for="">Địa chỉ</label>
                    <input type="text" placeholder="Nhập địa chỉ" name="txtdiaChi" id="txtdiaChi" style="border-radius: 5px; border: 1px solid #696969;" value="<?php echo isset($diaChi) ? $diaChi : ''; ?>"readonly>
                    <span id="addressError" style="color: red;"></span>
                </div>

                <div class="form-row">
                    <label for="">Khu vực phụ trách</label>
                    <input type="text" placeholder="Nhập khu vực phụ trách" name="txtKV" id="txtKV" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;" value="<?php echo isset($khuVucPhuTrach) ? $khuVucPhuTrach : ''; ?>"readonly>
                    <!-- <span id="txtuserNameError" style="color: red;"></span> -->
                </div>

                <div class="form-row">
                    <label for="">Password</label>
                    <input type="text" placeholder="Nhập password" name="txtPW" id="txtPW" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;" value="<?php echo isset($password) ? $password : ''; ?>"readonly>
                    <!-- <span id="txtuserNameError" style="color: red;"></span> -->
                </div>
                <div class="form-row">
                    <label for="">Lý do cảnh báo</label>
                    <input type="text" placeholder="Nhập lý do cảnh báo .." name="txtCB" id="txtCB" style="border-radius: 5px; border: 1px solid #000000; margin-top: 1px;" value="">
                    <!-- <span id="txtuserNameError" style="color: red;"></span> -->
                </div>

            </div>
            <div class="knot">
                <a id="nutClose">
                    <input type="reset" name="nut" id="nut" value="Hủy" class="btnCancel" onclick="cancelAction()">
                </a>
                <input type="submit" name="nut" id="nut" value="Lưu" class="btnSave">
            </div>



        </form>
        </div>
    </div>
    <script>
        function validateForm() {
            // Lấy giá trị từ các trường input
            var lydo = document.getElementById("txtCB").value;

            // Kiểm tra xem các trường có rỗng không
            if (lydo.trim() === "") {
                alert("Vui lòng nhập lý do.");
                return false; // Ngăn form được gửi đi
            }

            // Nếu tất cả các trường đều không rỗng, cho phép form được gửi đi
            return true;
        }
    </script>

    <script>
        function goToEditPageWithId(maShipper) {
            // Encode layid using btoa
            var encodedId = btoa(maShipper);

            // Replace "Edit.php" with your actual Edit page URL
            window.location.href = "TrangEdit.php?maShipper=" + encodedId;
        }
    </script>
</body>

</html>