<?php
class admin
{
    private $con; // Lưu trữ kết nối CSDL

    //Lỗi khi select m_user_period
    public function connect()
    {
        if (!$this->con) {
            $this->con = mysqli_connect("localhost", "root", "");
            if (!$this->con) {
                echo 'Không kết nối được csdl';
                exit();
            } else {
                mysqli_select_db($this->con, "giaohang");
                mysqli_query($this->con, "SET NAMES UTF8");
            }
        }
        return $this->con;
    }

//Ma hoa
public function xuatUser($sql)
{
    $link = $this->connect(); // Lấy kết nối CSDL
    $ketqua = mysqli_query($link, $sql);

    if ($ketqua) {
        if (mysqli_num_rows($ketqua) > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                $tenLoHang = $row['tenLoHang'];
                $maLoHang = $row['maLoHang'];

                echo '
                <tr style="text-align: center;">
                    <td style="max-width: 25px;">' . $tenLoHang . '</td>
                    <td style="text-align: center; font-size: 16px; margin: 5px 0px;">
                        <a href="chitietdonhang.php?maLoHang=' . $maLoHang . '"><button>Xem chi tiết</button></a>
                    </td>
                </tr>';
            }
        } else {
            echo '
            <tr style="text-align: center;">
                <td colspan="2" style="color: red;">Mã lô hàng không tồn tại</td>
            </tr>';
        }
    } else {
        echo 'Lỗi truy vấn: ' . mysqli_error($link);
    }
    mysqli_close($link);
}

    public function xuatDonHang($sql)
{
    $link = $this->connect(); // Lấy kết nối CSDL
    $ketqua = mysqli_query($link, $sql);

    if ($ketqua) {
        if (mysqli_num_rows($ketqua) > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                echo "<tr>";
                echo "<td>" . $row['maDonHang'] . "</td>";
                echo "<td>" . $row['ngayDatHang'] . "</td>";
                echo "<td>" . $row['tenSanPham'] . "</td>";
                echo "<td>" . $row['sDT'] . "</td>";
                echo "<td>" . $row['tenKH'] . "</td>";
                echo "<td>" . $row['uTien'] . "</td>";
                echo "<td>" . $row['soLuong'] . "</td>";
                echo "<td>" . $row['gia'] . "</td>";
                echo "<td>" . $row['diaChiKH'] . "</td>";
                echo "<td>" . $row['diaChiShop'] . "</td>";
                echo "<td>" . $row['trangThai'] . "</td>";
                echo "<td>" . $row['maLo'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='10' style='text-align:center;'>Đơn hàng không tồn tại</td></tr>";
        }
    } else {
        echo 'Lỗi truy vấn: ' . mysqli_error($link);
    }
    mysqli_close($link);
}

    public function luongNV($sql)
    {
        $link = $this->connect(); // Lấy kết nối CSDL
        $ketqua = mysqli_query($link, $sql);
    
        if ($ketqua) {
            $num_rows = mysqli_num_rows($ketqua);
            if ($num_rows > 0) {
                while ($row = mysqli_fetch_array($ketqua)) {
                    $luong = 4000000 + $row['soLuongDonHang'] * 5000;
                    echo "<tr>";
                    echo "<td>" . $row['maShipper'] . "</td>";
                    echo "<td>" . $row['tenShipper'] . "</td>";
                    echo "<td>" . $row['sDT'] . "</td>";
                    echo "<td>" . $row['khuVucPhuTrach'] . "</td>";
                    echo "<td>" . $row['diaChi'] . "</td>";
                    echo "<td>" . $row['thoiGian'] . "</td>";
                    echo "<td>" . $row['soLuongDonHang'] . "</td>";
                    echo "<td>" . number_format($luong, 0, ',', '.') . " VND</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>Bạn chưa giao thành công đơn nào nên chưa có lương</td></tr>";
            }
        } else {
            echo 'Lỗi truy vấn: ' . mysqli_error($link);
        }
        mysqli_close($link);
    }
    
    
    public function xuatDonHangUTien($sql)
    {
        $link = $this->connect(); // Lấy kết nối CSDL
        $ketqua = mysqli_query($link, $sql);


        if ($ketqua) {
            while ($row = mysqli_fetch_array($ketqua)) {
                echo "<tr>";
                echo "<td>" . $row['maDonHang'] . "</td>";
                echo "<td>" . $row['ngayDatHang'] . "</td>";
                echo "<td>" . $row['tenSanPham'] . "</td>";
                echo "<td>" . $row['uTien'] . "</td>";
                echo "<td>" . $row['soLuong'] . "</td>";
                echo "<td>" . $row['gia'] . "</td>";
                echo "<td>" . $row['diaChiKH'] . "</td>";
                echo "<td>" . $row['diaChiShop'] . "</td>";
                echo "<td>" . $row['trangThai'] . "</td>";
                echo "<td>" . $row['maLo'] . "</td>";
                echo "</tr>";

                //<i class="fa-regular fa-copy iconCopy" data-userid="' . $row['UserId'] . '"></i> | <i class="fa-solid fa-pen iconEdit" style="color: #f2B705;" data-userid="' .$encodedUserId $row['UserId'] . '"></i>
            }
        } else {
            echo 'Lỗi truy vấn: ' . mysqli_error($link);
        }
        mysqli_close($link);
    }

}