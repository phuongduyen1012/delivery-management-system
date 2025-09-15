<?php
// Kết nối đến cơ sở dữ liệu MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "giaohang";

$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Truy vấn để lấy dữ liệu từ các bảng và tổ chức dữ liệu thành các mảng
$data_thanhcong = array();
$data_thatbai = array();
$data_suco = array();

// Hàm để thực hiện truy vấn và lấy dữ liệu từ cơ sở dữ liệu
function fetchData($conn, $query) {
    $result = $conn->query($query);
    $data = array();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

// Lấy dữ liệu từ bảng donhangthanhcong
$query_thanhcong = "SELECT MONTH(thoiGian) AS thang, COUNT(*) AS so_luong FROM donhangthanhcong GROUP BY MONTH(thoiGian)";
$data_thanhcong = fetchData($conn, $query_thanhcong);

// Tương tự cho bảng donhangthatbai và donhangsuco
$query_thatbai = "SELECT MONTH(thoiGian) AS thang, COUNT(*) AS so_luong FROM donhangthatbai GROUP BY MONTH(thoiGian)";
$data_thatbai = fetchData($conn, $query_thatbai);

$query_suco = "SELECT MONTH(thoiGian) AS thang, COUNT(*) AS so_luong FROM donhangsuco GROUP BY MONTH(thoiGian)";
$data_suco = fetchData($conn, $query_suco);

// Đóng kết nối cơ sở dữ liệu
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biểu đồ đơn hàng</title>
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="./css/trangchu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Bao gồm thư viện Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Định dạng container */
        .chart-container {
            width: 70%; /* Chiếm khoảng 70% chiều rộng của màn hình */
            margin: auto; /* Canh giữa container */
            padding: 20px; /* Khoảng cách giữa container và biểu đồ */
        }

        canvas {
            width: 100%; /* Chiếm toàn bộ chiều rộng của container */
            height: auto; /* Chiều cao tự động tính theo tỷ lệ */
        }
    </style>
</head>
<meta charset="UTF-8">

<body>
<?php include("header.php"); ?>

    <div class="chart-container">
        <canvas id="myChart" style="margin-top: 150px;"></canvas>
        <br>
        <h1 style="text-align: center;">Biểu đồ thể hiện tình trạng đơn hàng của năm 2024</h1>
    </div>
    
    <script>
        // Dữ liệu từ PHP
        var data_thanhcong = <?php echo json_encode($data_thanhcong); ?>;
        var data_thatbai = <?php echo json_encode($data_thatbai); ?>;
        var data_suco = <?php echo json_encode($data_suco); ?>;

        // Thiết lập dữ liệu cho biểu đồ
        var monthLabels = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
        var dataThanhCong = new Array(12).fill(0);
        var dataThatBai = new Array(12).fill(0);
        var dataSuCo = new Array(12).fill(0);

        data_thanhcong.forEach(obj => {
            dataThanhCong[obj.thang - 1] = obj.so_luong; // obj.thang - 1 to match index (0-11)
        });
        data_thatbai.forEach(obj => {
            dataThatBai[obj.thang - 1] = obj.so_luong;
        });
        data_suco.forEach(obj => {
            dataSuCo[obj.thang - 1] = obj.so_luong;
        });

        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Thành công',
                    backgroundColor: 'blue',
                    data: dataThanhCong
                }, {
                    label: 'Thất bại',
                    backgroundColor: 'red',
                    data: dataThatBai
                }, {
                    label: 'Sự cố',
                    backgroundColor: 'green',
                    data: dataSuCo
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });
    </script>
    <?php include("footer.php"); ?>
</body>
</html>
