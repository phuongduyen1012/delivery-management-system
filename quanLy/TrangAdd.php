<?php
include("class/clstmdt.php");
$p = new admin();
$link = mysqli_connect("localhost", "root", "", "giaohang");

// Hàm lấy mã shipper tiếp theo
function getNextShipperId($link) {
    $sql = "SELECT MAX(CAST(SUBSTRING(maShipper, 3) AS UNSIGNED)) AS max_id FROM shipper";
    $result = mysqli_query($link, $sql);
    $row = mysqli_fetch_assoc($result);
    $max_id = $row['max_id'];
    
    // Tạo mã mới bằng cách tăng mã lớn nhất lên một đơn vị và thêm 'sp' vào trước
    $new_id = 'sp' . str_pad($max_id + 1, 2, '0', STR_PAD_LEFT);
    
    return $new_id;
}

$next_shipper_id = getNextShipperId($link); // Di chuyển lệnh này ra ngoài hàm

// Hàm kiểm tra dữ liệu nhập vào
function validateInput($inputId, $inputValue) {
    $inputValue = trim($inputValue);

    // Kiểm tra rỗng
    if ($inputValue === "") {
        return "Vui lòng nhập giá trị.";
    }

    // Kiểm tra số điện thoại bắt đầu bằng 0 và không được phép nhập chữ
    if ($inputId === "txtsdt") {
        if (!preg_match('/^[0][0-9]+$/', $inputValue)) {
            return "Số điện thoại phải bắt đầu bằng số 0 và chỉ được nhập số.";
        }
    }

    // Kiểm tra email
    if ($inputId === "txtmail") {
        if (!filter_var($inputValue, FILTER_VALIDATE_EMAIL)) {
            return "Email phải có định dạng example@gmail.com.";
        }
    }

    return "";
}

// Hàm kiểm tra toàn bộ form
function validateForm() {
    $isValid = true;

    // Mảng chứa các input và lỗi tương ứng
    $inputErrors = array();

    // Kiểm tra từng trường dữ liệu
    $inputIds = array("txtmaShipper", "txttenShipper", "txtsdt", "txtmail", "txtdiaChi", "txtKV", "txtPW");

    foreach ($inputIds as $inputId) {
        $error = validateInput($inputId, $_POST[$inputId]);
        if ($error !== "") {
            $inputErrors[$inputId] = $error;
            $isValid = false;
        }
    }

    // Xuất thông báo lỗi
    if (!$isValid) {
        foreach ($inputErrors as $inputId => $error) {
            echo '<script>document.getElementById("' . $inputId . 'Error").innerHTML = "' . $error . '";</script>';
        }
    }

    return $isValid;
}

// Xử lý khi nhấn nút Lưu
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nut']) && $_POST['nut'] == 'Lưu') {
    if (validateForm()) {
        // Lấy thông tin người dùng từ form
        $maShipper = $next_shipper_id;
        $tenShipper = $_REQUEST['txttenShipper'];
        $sDT = $_REQUEST['txtsdt'];
        $mail = $_REQUEST['txtmail'];
        $gioiTinh = $_REQUEST['txtgioitinh'];
        $diaChi = $_REQUEST['txtdiaChi'];
        $khuVucPhuTrach = $_REQUEST['txtKV'];
        $password = $_REQUEST['txtPW'];
      
        // Kiểm tra trùng ID
        if ($p->isEmailExist($mail)) {
            // Nếu email đã tồn tại, hiển thị thông báo và giữ nguyên dữ liệu đã nhập
            echo '<script language="javascript">
                alert("Email này đã tồn tại. Vui lòng chọn email khác.");
                window.history.back();
            </script>';
        }   else {
            // Nếu maShipper chưa tồn tại, thực hiện thêm mới thông tin shipper
            $sqlUser = "INSERT INTO shipper (maShipper, tenShipper, sDT, email, diaChi, gioiTinh, khuVucPhuTrach, password)
                        VALUES ('$maShipper', '$tenShipper', '$sDT', '$mail', '$diaChi', '$gioiTinh', '$khuVucPhuTrach', '$password')";

            // Thực hiện truy vấn thêm thông tin người dùng
            $resultUser = $p->themxoasua($sqlUser);

            // Hiển thị thông báo thành công và chuyển hướng về trang chủ
            echo '<script language="javascript">alert("Thêm thành công"); window.location.href = "TrangChu.php";</script>';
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
    <link rel="stylesheet" href="./css/trangadd.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- CALENDAR 1 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- icon CALENDAR -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" />

    <title>Add</title>

    <style>
        .btnCancel {
            padding-left: 9px;
            padding-right: 9px;
            padding-top: 4.5px;
            padding-bottom: 4.2px;
            margin-top: 15px;
            border: none;
            font-size: 1em;
        }

        .btnSave {
            width: 60px;
            padding: 3.1px 12px 6px;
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

        input[type="radio"] {
            transform: scale(1.3);
            /* Tăng kích thước lên 1.5 lần */
            margin-right: 5px;
            /* Để giữ khoảng cách giữa nút radio và nhãn */
        }

        input[type="radio"]:checked {
            background-color: gray;
            /* Màu xám */
            color: gray;
            border: black;
        }
    </style>

</head>

<body>
    
    <!-- Bỏ margin: auto; all nằm bên trái, có: nằm giữa trang -->
    <div class="container" style="width: 60%; margin-left: 8px; height: auto; border: none; border-bottom: 1px solid #e0e0e0;">
        <div class="heading1" style="padding: 10px 0 10px 5px; border-bottom: 1px solid #e0e0e0; margin-bottom: 10px;">
            <h2 style="color: #000000;">Thêm nhân viên giao hàng</h2>
        </div>

        <form method="POST" enctype="multipart/form-data" name="form1" id="form1">
            <div class="main">
                <div class="form-row">
                    <label for="" style="padding-top:5px;">Mã Shipper</label>
                    <input type="text" placeholder="Nhập mã shipper" name="txtmaShipper" id="txtmaShipper" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;" value="<?php echo $next_shipper_id; ?>" readonly>
                    <span id="txtmaShipperError" style="color: red;"></span>
                </div>
                <div class="form-row">
                    <label for="">Tên shipper</label>
                    <input type="text" placeholder="Nhập tên shipper" name="txttenShipper" id="txttenShipper" style="border-radius: 5px; border: 1px solid #696969;">
                    <span id="txttenShipperError" style="color: red;"></span>
                </div>
                <div class="form-row">
                    <label for="">Số điện thoại</label>
                    <input type="text" placeholder="Nhập số điện thoại" name="txtsdt" id="txtsdt" style="border-radius: 5px; border: 1px solid #696969;">
                    <span id="txtsdtError" style="color: red;"></span>
                </div>
                <div class="form-row">
                    <label for="">Email</label>
                    <input type="text" placeholder="Nhập email" name="txtmail" id="txtmail" style="border-radius: 5px; border: 1px solid #696969;">
                    <span id="txtmailError" style="color: red;"></span>
                </div>
                <div class="form-row">
                    <label for="">Giới tính</label> <br>
                    <input type="radio" name="txtgioitinh" id="" value="0" checked>
                    <label for="" style="margin-right: 5px;">Nam</label>
                    <input type="radio" name="txtgioitinh" id="" value="1">
                    <label for="">Nữ</label>
                    <span id="txtgenderError" style="color: red;"></span>
                </div>
                <div class="form-row">
                    <label for="">Địa chỉ</label>
                    <input type="text" placeholder="Nhập địa chỉ" name="txtdiaChi" id="txtdiaChi" style="border-radius: 5px; border: 1px solid #696969;">
                    <span id="txtdiaChiError" style="color: red;"></span>
                </div>
                <div class="form-row">
                    <label for="">Khu vực phụ trách</label>
                    <input type="text" placeholder="Nhập khu vực phụ trách" name="txtKV" id="txtKV" style="border-radius: 5px; border: 1px solid #696969;">
                    <span id="txtKVError" style="color: red;"></span>
                </div>
                <div class="form-row">
                    <label for="">Mật khẩu</label>
                    <input type="password" placeholder="Nhập mật khẩu" name="txtPW" id="txtPW" style="border-radius: 5px; border: 1px solid #696969;">
                    <span id="txtPWError" style="color: red;"></span>
                </div>
            </div>
            <div class="knot" style="text-align: center;">
            <a id="nutClose">
                    <input type="reset" name="nut" id="nut" value="Hủy" class="btnCancel" onclick="cancelAction()">
                </a>
                <button class="btnSave" type="submit" name="nut" value="Lưu" onclick="return validateForm()">Lưu</button>
            </div>
        </form>
    </div>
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




    <script>
        function clearErrors() {
            let errorElements = document.querySelectorAll('span[id$="Error"]');
            for (let element of errorElements) {
                element.innerHTML = '';
            }
        }

        function validateForm() {
            clearErrors(); // Xóa thông báo lỗi trước khi bắt đầu kiểm tra mới

            let isValid = true;

            // Kiểm tra từng trường dữ liệu
            let inputIds = ["txtmaShipper", "txttenShipper", "txtsdt", "txtmail", "txtdiaChi", "txtKV", "txtPW"];
            let inputErrors = {};

            inputIds.forEach(function (inputId) {
                let inputValue = document.getElementById(inputId).value.trim();

                if (inputValue === "") {
                    inputErrors[inputId] = "Vui lòng nhập giá trị.";
                    isValid = false;
                }

                if (inputId === "txtsdt" && inputValue !== "") {
                    if (!/^[0][0-9]+$/.test(inputValue)) {
                        inputErrors[inputId] = "Số điện thoại phải bắt đầu bằng số 0 và chỉ được nhập số.";
                        isValid = false;
                    }
                }

                if (inputId === "txtmail" && inputValue !== "") {
                    let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                    if (!emailPattern.test(inputValue)) {
                        inputErrors[inputId] = "Email phải có định dạng example@gmail.com.";
                        isValid = false;
                    }
                }
            });

            // Hiển thị thông báo lỗi
            for (let inputId in inputErrors) {
                document.getElementById(inputId + "Error").innerHTML = inputErrors[inputId];
            }

            return isValid;
        }
    </script>
    
</body>


</html>
