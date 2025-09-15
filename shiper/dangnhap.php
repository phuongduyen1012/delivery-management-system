<?php
session_start(); // Bắt đầu phiên
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</head>
<body>
<section class="text-center text-lg-start">
  <style>
    .rounded-t-5 {
      border-top-left-radius: 0.5rem;
      border-top-right-radius: 0.5rem;
    }
    @media (min-width: 992px) {
      .rounded-tr-lg-0 {
        border-top-right-radius: 0;
      }
      .rounded-bl-lg-5 {
        border-bottom-left-radius: 0.5rem;
      }
    }
  </style>
  <div class="card mb-3">
    <div class="row g-0 d-flex align-items-center">
      <div class="col-lg-4 d-none d-lg-flex">
        <a href="../khachhang/TrangChuKH.php">
          <img src="../shiper/img/anh1.jpg" alt="Trendy Pants and Shoes" class="w-100 rounded-t-5 rounded-tr-lg-0 rounded-bl-lg-5" />
        </a>
      </div>

      <div class="col-lg-8">
        <div class="card-body py-5 px-md-5">
          <form method="POST" action="">
            <!-- Email input -->
            <div class="form-outline mb-4">
            <label class="form-label" for="form2Example1" style="margin-left: -865px;">Email</label>
              <input type="email" name="email" id="form2Example1" placeholder="Nhập email" class="form-control" required />
              
            </div>
            <!-- Password input -->
            <div class="form-outline mb-4">
            <label class="form-label" for="form2Example2" style="margin-left: -830px;">Mật khẩu</label>
              <input type="password" name="password" id="form2Example2" placeholder="Nhập Mật khẩu" class="form-control" required />
             
            </div>
            <!-- 2 column grid layout for inline styling -->
            <div class="row mb-4">
              <div class="col d-flex justify-content-center">
                <!-- Checkbox -->
                <div class="form-check">
                  <!-- <input class="form-check-input" type="checkbox" value="" id="form2Example31" checked /> -->
                  <!-- <label class="form-check-label" for="form2Example31"> Remember me </label> -->
                </div>
              </div>
              <div class="col">
                <!-- Simple link -->
                <!-- <a href="#!">Forgot password?</a> -->
              </div>
            </div>
            <!-- Submit button -->
            <button type="submit" name="login" class="btn btn-primary btn-block mb-4">Đăng nhập</button>
          </form>

          <?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Database connection
    $servername = "localhost";
    $username = "root";
    $dbpassword = "";
    $dbname = "giaohang";

    $conn = new mysqli($servername, $username, $dbpassword, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    

    // Query to check credentials in quanly table
    $sql = "SELECT maQuanLy FROM quanly WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($maQuanLy);
    $stmt->fetch();
    

    if ($stmt->num_rows > 0) {
        // Successful login as quanly
        $_SESSION['maQuanLy'] = $maQuanLy;
        $encodedMaQuanLy = urlencode(base64_encode($maQuanLy));
        $url = "../quanly/Trangchu.php?maQuanLy=$encodedMaQuanLy";
        header("Location: $url");
        exit();
    }

    // Query to check credentials in nhanvienkho table
    $sql = "SELECT maNhanVienKho FROM nhanvienkho WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($maNhanVienKho);
    $stmt->fetch();

    if ($stmt->num_rows > 0) {
        // Successful login as nhanvienkho
        $_SESSION['maNhanVienKho'] = $maNhanVienKho;
        $encodedMaNhanVienKho = urlencode(base64_encode($maNhanVienKho));
        $url = "../nhanvienkho/xemlohang.php?maQuanLy=$encodedMaQuanLy";
        header("Location: $url");
        exit();
    }

    // Query to check credentials in giamdoc table
    $sql = "SELECT maGiamDoc FROM giamdoc WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($maGiamDoc);
    $stmt->fetch();

    if ($stmt->num_rows > 0) {
        // Successful login as giamdoc
        $_SESSION['maGiamDoc'] = $maGiamDoc;
        $encodedMaGiamDoc = urlencode(base64_encode($maGiamDoc));
        $url = "../giamdoc/bieudo.php?maQuanLy=$encodedMaQuanLy";
        header("Location: $url");
        exit();
    }
    $sql = "SELECT maShipper FROM shipper WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($maShipper);
    $stmt->fetch();

    if ($stmt->num_rows > 0) {
        // Successful login, store maShipper in session
        $_SESSION['maShipper'] = $maShipper;
        $encodedMaShipper = urlencode(base64_encode($maShipper));
        $url = "danhsachlohang.php?maShipper=$encodedMaShipper";
        header("Location: $url");
        exit();
    }

    // Invalid credentials
    echo "<div class='alert alert-danger' role='alert'>Invalid email or password.</div>";

    $stmt->close();
    $conn->close();
}
?>


        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>
