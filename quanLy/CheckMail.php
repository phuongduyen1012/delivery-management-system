<?php
include("class/clstmdt.php");

$p = new admin();
$link = $p->connect();


if (isset($_GET['mail'])) {
    $mail = $_GET['mail'];

    // Kiểm tra và xử lý thông tin, có thể làm gì đó với $mail ở đây

    // Hiển thị thông tin
    echo '<html>
            <head>
                <title>Email Verification</title>
            </head>
            <body>
                <p>Subject: サインアップの成功</p>
                <p> おめでとう！ 正常に登録されました。</p>
                <p>From: duyenbnp@imlink.vn</p>
            </body>
          </html>';
} else {
    // Nếu không có tham số truyền vào, chuyển hướng về trang chính
    header('Location: TrangChu.php');
    exit();
}
?>
