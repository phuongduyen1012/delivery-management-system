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
    }
}
            // Đảm bảo đã bao gồm clstmdt.php và định nghĩa lớp admin

            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nut'])) {
                switch ($_POST['nut']) {
                    case 'Lưu':
                        // Kiểm tra đầu vào của người dùng
                        $maShipper = $_POST['idcansua']; // Bạn có thể sử dụng POST trực tiếp ở đây
                        $tenShipper = mysqli_real_escape_string($p->connect(), $_POST['txttenShipper']);
                        $sDT = mysqli_real_escape_string($p->connect(), $_POST['txtsdt']);
                        $email = mysqli_real_escape_string($p->connect(), $_POST['txtmail']);
                        $gioiTinh = $_POST['txtgioitinh']; // Giả sử đó là số nguyên
                        $diaChi = mysqli_real_escape_string($p->connect(), $_POST['txtdiaChi']);
                        $khuVucPhuTrach = mysqli_real_escape_string($p->connect(), $_POST['txtKV']);
                        $password = mysqli_real_escape_string($p->connect(), $_POST['txtPW']);
                        if ($p->isEmailExistForUpdate($email, $maShipper)) {
                            // Email đã tồn tại cho một người khác, thông báo lỗi và ngăn người dùng tiếp tục
                            echo '<meta charset="UTF-8">';
                            echo '<script>alert("Email đã tồn tại cho một người khác!");
                            window.history.back();
                            </script>';
                        
                            exit;
                        }
                        // Chuẩn bị câu lệnh SQL bằng câu lệnh chuẩn bị để ngăn chặn SQL Injection
                        $updateUserSql = "UPDATE shipper SET tenShipper=?, sDT=?, email=?, diaChi=?, gioiTinh=?, khuVucPhuTrach=?, password=? WHERE maShipper=?";
                        $stmt = mysqli_prepare($p->connect(), $updateUserSql);

                        // Gắn các tham số
                        mysqli_stmt_bind_param($stmt, "ssssisss", $tenShipper, $sDT, $email, $diaChi, $gioiTinh, $khuVucPhuTrach, $password, $maShipper);

                        // Thực thi câu lệnh
                        mysqli_stmt_execute($stmt);

                        // Kiểm tra lỗi
                        if (mysqli_stmt_error($stmt)) {
                            // Xử lý lỗi, ví dụ: hiển thị thông báo lỗi
                            echo "Lỗi: " . mysqli_stmt_error($stmt);
                        } else {
                            // Chuyển hướng sau khi cập nhật thành công
                            echo '<meta charset="UTF-8">';
                            echo '<script>alert("Cập nhật thành công!"); window.location.href = "TrangChu.php";</script>';
                            exit;
                        }

                        // Đóng câu lệnh
                        mysqli_stmt_close($stmt);

                        break;
                }
            }
?>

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

    <title>Chỉnh sửa</title>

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

    <style>
        .btnCancel {
            padding: 3.5px 9px;
            margin-top: 15px;
            border: none;
            font-size: 1.1em;
        }

        .btnSave {
            padding: 3.5px 10px;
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
    </style>
    <script>
        function validateInput(inputId) {
            var inputValue = document.getElementById(inputId).value;
            var errorSpanId = inputId + 'Error';

            // Kiểm tra nếu trường là rỗng
            if (inputValue === '') {
                document.getElementById(errorSpanId).innerHTML = 'Vui lòng nhập đầy đủ';
                return false;
            } else {
                document.getElementById(errorSpanId).innerHTML = ''; // Xóa thông báo lỗi nếu có
                return true;
            }
            return true;
        }




        $(document).ready(function() {
            $("#form1").submit(function() {
                var maShipper = $("#txtmaShipper").val();
                var tenShipper = $("#txttenShipper").val();
                var gioiTinh = $("input[name='txtgioitinh']:checked").val();
                var email = $("#txtmail").val();
                var diaChi = $("#diaChi").val();

                // ユーザー名 100
                if (userName.length > 100) {
                    $("#txtuserNameError").text("ユーザー名は100文字以下で入力してください。");
                    return false;
                } else {
                    $("#txtuserNameError").text("");
                }

                // メール 256
                if (email.length > 256) {
                    $("#txtmailError").text("メールは256文字以下で入力してください。");
                    return false;
                } else {
                    $("#txtmailError").text("");
                }


                // 住所 256
                if (address.length > 256) {
                    $("#addressError").text("住所は256文字以下で入力してください。");
                    return false;
                } else {
                    $("#addressError").text("");
                }

                // Thêm kiểm tra email
                if (!validateEmail(email)) {
                    $("#txtmailError").text("有効なメールアドレスを入力してください。 形式は名前@imlink.co.jpです。");
                    return false;
                } else {
                    $("#txtmailError").text(""); // Xóa thông báo lỗi nếu có
                }

                return true; // Cho phép submit nếu không có lỗi
            });
        });
    </script>


</head>

<body>
    <div class="container" style="width: 60%;
    height: auto;
    margin-left: 8px;
    border: none;
    margin-top: 5px;
    border-bottom: 1px solid #e0e0e0;">
        <div class="heading1" style="
    padding: 10px 0 10px 5px;
    border-bottom: 1px solid #e0e0e0; margin-bottom: 10px;">
            <h2 style="color: #000000;">Chỉnh sửa thông tin nhân viên giao hàng</h2>
        </div>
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
                        value="<?php echo isset($tenShipper) ? $tenShipper : ''; ?>">
                    <!-- <span id="txtuserNameError" style="color: red;"></span> -->
                </div>

                <div class="form-row">
                    <label for="">Số điện thoại</label>
                    <input type="number" placeholder="Nhập số điện thoại" name="txtsdt" id="txtsdt" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;"value="<?php echo isset($sDT) ? $sDT : ''; ?>">
                    <!-- <span id="txtuserNameError" style="color: red;"></span> -->
                </div>
                <div class="form-row">
                    <label for="">Email</label>
                    <input type="text" placeholder="Nhập email" name="txtmail" id="txtmail" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;" oninput="validateInput('txtmail')" value="<?php echo isset($email) ? $email : ''; ?>">
                    <span id="txtmailError" style="color: red;"></span>
                </div>

                <div class="form-row">
                    <label for="">Địa chỉ</label>
                    <input type="text" placeholder="Nhập địa chỉ" name="txtdiaChi" id="txtdiaChi" style="border-radius: 5px; border: 1px solid #696969;" value="<?php echo isset($diaChi) ? $diaChi : ''; ?>">
                    <span id="addressError" style="color: red;"></span>
                </div>
                
                <div class="form-row">
                    <label for="">Giới tính</label> <br>
                    <input type="radio" name="txtgioitinh" id="" value="0" <?php echo isset($gioiTinh) && $gioiTinh == 0 ? 'checked' : ''; ?>>
                    <label for="male" style="margin-right: 5px;">Nam</label>
                    <input type="radio" style="font-size:2em;" name="txtgioitinh" id="" value="1" <?php echo isset($gioiTinh) && $gioiTinh == 1 ? 'checked' : ''; ?>>
                    <label for="female">Nữ</label>
                    <span id="txtgenderError" style="color: red;"></span>
                </div>

                <div class="form-row">
                    <label for="">Khu vực phụ trách</label>
                    <input type="text" placeholder="Nhập khu vực phụ trách" name="txtKV" id="txtKV" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;" value="<?php echo isset($khuVucPhuTrach) ? $khuVucPhuTrach : ''; ?>">
                    <!-- <span id="txtuserNameError" style="color: red;"></span> -->
                </div>

                <div class="form-row">
                    <label for="">Password</label>
                    <input type="text" placeholder="Nhập password" name="txtPW" id="txtPW" style="border-radius: 5px; border: 1px solid #696969; margin-top: 1px;" value="<?php echo isset($password) ? $password : ''; ?>">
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
    <script>
        function validateForm() {
    // Lấy giá trị từ các trường input
    var tenShipper = document.getElementById("txttenShipper").value;
    var sdt = document.getElementById("txtsdt").value;
    var email = document.getElementById("txtmail").value;
    var diaChi = document.getElementById("txtdiaChi").value;
    var gioiTinh = document.querySelector('input[name="txtgioitinh"]:checked');
    var khuVucPhuTrach = document.getElementById("txtKV").value;
    var password = document.getElementById("txtPW").value;

    // Kiểm tra xem các trường có rỗng không
    if (tenShipper.trim() === "") {
        alert("Vui lòng nhập tên shipper.");
        return false; // Ngăn form được gửi đi
    }
    if (sdt.trim() === "") {
        alert("Vui lòng nhập số điện thoại.");
        return false; // Ngăn form được gửi đi
    }
    // Kiểm tra định dạng số điện thoại
    if (!/^0/.test(sdt)) {
        alert("Số điện thoại không hợp lệ. Số điện thoại phải bắt đầu bằng số 0.");
        return false; // Ngăn form được gửi đi
    }
    if (email.trim() === "") {
        alert("Vui lòng nhập email.");
        return false; // Ngăn form được gửi đi
    }
    // Kiểm tra định dạng email
    if (!/^[a-zA-Z0-9._%+-]+@gmail\.com$/.test(email)) {
        alert("Định dạng email không hợp lệ. Email phải có định dạng @gmail.com.");
        return false; // Ngăn form được gửi đi
    }
    if (diaChi.trim() === "") {
        alert("Vui lòng nhập địa chỉ.");
        return false; // Ngăn form được gửi đi
    }
    if (gioiTinh === null) {
        alert("Vui lòng chọn giới tính.");
        return false; // Ngăn form được gửi đi
    }
    if (khuVucPhuTrach.trim() === "") {
        alert("Vui lòng nhập khu vực phụ trách.");
        return false; // Ngăn form được gửi đi
    }
    if (password.trim() === "") {
        alert("Vui lòng nhập mật khẩu.");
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