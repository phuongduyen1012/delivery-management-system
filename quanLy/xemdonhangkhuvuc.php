<?php
include("../nhanvienkho/class/clstmdt1.php");
$p = new admin();

// Initialize the SQL query
$sql = "SELECT maLocLoHang, Phuong FROM `locdonhangtheokhuvuc`";

// Check if a search keyword is provided
if (isset($_POST['key']) && !empty($_POST['key'])) {
    $key = $_POST['key'];
    $sql .= " WHERE maLocLoHang LIKE '%" . mysqli_real_escape_string($p->connect(), $key) . "%'";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" />
    <title>Đơn hàng khu vực</title>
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
        }

        table {
            border-collapse: collapse;
            width: 98%;
            margin-left: 1%;
            font-size: 14px;
        }

        th,
        td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        td {
            word-wrap: break-word;
            max-width: 100px;
        }

        td:hover {
            overflow: visible !important;
            white-space: normal !important;
            text-overflow: unset !important;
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
<?php include("header.php"); ?>
    <div class="heading">
        <div class="user" style="font-size: 30px; color: black;">
            <b style="margin-top: 5px; margin-right: 8px;">Xin chào Quản Lý</b>
        </div>
    </div>
    <div class="container">
        <div class="list" style="font-size: 19px; background-color: #f5f5f5;">
            <div style="height: 40px"></div>
        </div>

        <p style="width: 200px; margin-top: -30px; margin-left: 40px; font-size: 17px;">Đơn Hàng Khu Vực</p>
        <div id="search" class="search" style="margin-right: 50px; margin:-20px 40px -32px;">
            <form class="d-flex search" action="" method="POST" style="height: 35px; border: 1px solid white;">
                <input name="key" type="text" placeholder="Tìm kiếm theo mã lọc" style="height: 32px; color: black; text-indent: 10px; padding: 0 75px 0 10px; border: 1px solid black;" />
                <button type="submit" style="border: none; background: white;">
                    <i class="fa-solid fa-magnifying-glass" style="color: #b1b1b1; margin-right: 18px;"></i>
                </button>
            </form>
        </div>
        <table style="color: black; margin-bottom: 30px;">
            <tr>
                <th>Mã lọc đơn hàng theo khu vực</th>
                <th>Xem đơn hàng</th>
            </tr>
            <?php $p->xuatdh($sql); ?>
        </table>
        <script>
            //Nút add
            document.getElementById('addButton').addEventListener('click', function() {
                window.location.href = 'TrangAdd.php';
            });

            // icon chỉnh sửa(pen) 
            var editIcons = document.querySelectorAll('.iconEdit');
            editIcons.forEach(function(icon) {
                icon.addEventListener('click', function() {
                    var maShipper = icon.getAttribute('data-userid');
                    window.location.href = 'TrangEdit.php?maShipper=' + maShipper;
                });
            });

            // XML export button
            document.getElementById('exportXMLButton').addEventListener('click', function() {
                window.location.href = 'export_xml.php';
            });
        </script>
    </div>
    <?php include("footer.php"); ?>
</body>
</html>
