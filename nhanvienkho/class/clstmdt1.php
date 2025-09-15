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
        // Check if any rows are returned
        if (mysqli_num_rows($ketqua) > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                $tenLoHang = $row['tenLoHang'];
                $maLoHang = $row['maLoHang'];

                echo '
                <tr style="text-align: center;">
                    <td style="max-width: 25px;">' . $tenLoHang . '</td>
                    <td style="text-align: center; font-size: 16px; margin: 5px 0px;">
                        <a href="lapphieunhapkho.php?maLoHang=' . $maLoHang . '"><button>Lập phiếu nhập kho</button></a>
                    </td>
                </tr>';
            }
        } else {
            // Display message when no rows are returned
            echo '
            <tr style="text-align: center;">
                <td colspan="2" style="text-align: center; font-size: 16px; margin: 5px 0px;">Lô hàng không tồn tại</td>
            </tr>';
        }
    } else {
        echo 'Lỗi truy vấn: ' . mysqli_error($link);
    }
    mysqli_close($link);
}

    public function xuatPhieuKho($sql)
    {
        $link = $this->connect(); // Lấy kết nối CSDL
        $ketqua = mysqli_query($link, $sql);
    
        // Kiểm tra xem có dòng dữ liệu nào được trả về không
        if ($ketqua) {
            // Kiểm tra số dòng dữ liệu trả về
            if (mysqli_num_rows($ketqua) > 0) {
                while ($row = mysqli_fetch_array($ketqua)) {
                    $maLocLoHang = $row['maLocLoHang'];
                    $tinhTrang = $row['tinhTrang'];
                    $Phuong = $row['Phuong'];
    
                    echo '
                    <tr style="text-align: center;">
                        <td style="max-width: 25px;">' . $maLocLoHang . '-' . $Phuong . '</td>
                        <td style="text-align: center; font-size: 16px; margin: 5px 0px;">
                            <a href="lapphieuxuatkho.php?maLocLoHang=' . $maLocLoHang . ' "><button>Lập phiếu</button></a>
                        <td style="max-width: 25px;">' . $tinhTrang . '</td>
                    </tr>';
                }
            } else {
                // Hiển thị thông báo nếu không có dữ liệu trả về
                echo '<tr><td colspan="3">Mã Lọc lô hàng không tồn tại</td></tr>';
            }
        } else {
            echo 'Lỗi truy vấn: ' . mysqli_error($link);
        }
        mysqli_close($link);
    }
    
    public function xuatycbt($sql)
{
    $link = $this->connect(); // Lấy kết nối CSDL
    $ketqua = mysqli_query($link, $sql);

    if ($ketqua) {
        if (mysqli_num_rows($ketqua) > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                $tenLoHang = $row['tenLoHang'];
                $maLoHang = $row['maLoHang'];
                $bienBangBoiThuong = $row['bienBangBoiThuong'];

                echo '
                <tr style="text-align: center;">
                    <td style="max-width: 25px;">' . $tenLoHang . '</td>
                    <td style="text-align: center; font-size: 16px; margin: 5px 0px;">
                        <a href="chitietphieuycbt.php?maLoHang=' . $maLoHang . '"><button>Lập phiếu yêu cầu bồi thường</button></a>
                    </td>
                    <td style="max-width: 25px;">' . $bienBangBoiThuong . '</td>
                </tr>';
            }
        } else {
            echo '
            <tr>
                <td colspan="3" style="text-align: center;">Tên Lô Hàng không tồn tại</td>
            </tr>';
        }
    } else {
        echo 'Lỗi truy vấn: ' . mysqli_error($link);
    }
    mysqli_close($link);
}

    public function xuatbbkk($sql)
{
    $link = $this->connect(); // Lấy kết nối CSDL
    $ketqua = mysqli_query($link, $sql);

    if ($ketqua) {
        if (mysqli_num_rows($ketqua) > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                $tenLoHang = $row['tenLoHang'];
                $maLoHang = $row['maLoHang'];
                $bbkk = $row['bbkk'];

                echo '
                <tr style="text-align: center;">
                    <td style="max-width: 25px;">' . $tenLoHang . '</td>
                    <td style="text-align: center; font-size: 16px; margin: 5px 0px;">
                        <a href="chitietbienbankiemke.php?maLoHang=' . $maLoHang . '"><button>Lập biên bản kiểm kê</button></a>
                    </td>
                    <td style="max-width: 25px;">' . $bbkk . '</td>
                </tr>';
            }
        } else {
            echo '
            <tr>
                <td colspan="3" style="text-align: center;">Tên Lô hàng không tồn tại</td>
            </tr>';
        }
    } else {
        echo 'Lỗi truy vấn: ' . mysqli_error($link);
    }
    mysqli_close($link);
}

    public function xuatdh($sql)
{
    $link = $this->connect(); // Lấy kết nối CSDL
    $ketqua = mysqli_query($link, $sql);

    if ($ketqua) {
        if (mysqli_num_rows($ketqua) > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                $maLocLoHang = $row['maLocLoHang'];
                $Phuong = $row['Phuong'];

                echo '
                <tr style="text-align: center;">
                    <td style="max-width: 25px;">' . $maLocLoHang . '-' . $Phuong . '</td>
                    <td style="text-align: center; font-size: 16px; margin: 5px 0px;">
                        <a href="xemchitiet.php?maLocLoHang=' . $maLocLoHang . '"><button>Xem chi tiết</button></a>
                    </td>
                </tr>';
            }
        } else {
            echo '
            <tr style="text-align: center;">
                <td colspan="2" style="color: red;">Mã lọc lô hàng không tồn tại</td>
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
                echo "<td>" . $row['sDT'] . "</td>";
                echo "<td>" . $row['tenKH'] . "</td>";
                echo "<td>" . $row['tenSanPham'] . "</td>";
                echo "<td>" . $row['uTien'] . "</td>";
                echo "<td>" . $row['soLuong'] . "</td>";
                echo "<td>" . $row['gia'] . " VND</td>";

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
public function xuatDonHang1($sql)
{
    $link = $this->connect(); // Lấy kết nối CSDL
    $ketqua = mysqli_query($link, $sql);

    if ($ketqua) {
        if (mysqli_num_rows($ketqua) > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                echo "<tr>";
                echo "<td>" . $row['maDonHang'] . "</td>";
                echo "<td>" . $row['ngayDatHang'] . "</td>";
                echo "<td>" . $row['sDT'] . "</td>";
                echo "<td>" . $row['tenKH'] . "</td>";
                echo "<td>" . $row['tenSanPham'] . "</td>";
                echo "<td>" . $row['uTien'] . "</td>";
                echo "<td>" . $row['soLuong'] . "</td>";
                echo "<td>" . $row['gia'] . " VND</td>";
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
public function xuatDHBT($sql)
{
    $link = $this->connect(); // Lấy kết nối CSDL
    $ketqua = mysqli_query($link, $sql);

    if ($ketqua) {
        if (mysqli_num_rows($ketqua) > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                echo "<tr>";
                echo "<td>" . $row['maDonHang'] . "</td>";
                echo "<td>" . $row['tenSanPham'] . "</td>";
                echo "<td>" . $row['sDT'] . "</td>";
                echo "<td>" . $row['tenKH'] . "</td>";
                echo "<td>" . $row['gia'] . " VND</td>";
                echo "<td>" . $row['soLuong'] . "</td>";
                echo "<td>" . $row['diaChiKH'] . "</td>";
                echo "<td>" . $row['lyDo'] . "</td>";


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
public function xuatDHKK($sql)
{
    $link = $this->connect(); // Lấy kết nối CSDL
    $ketqua = mysqli_query($link, $sql);

    if ($ketqua) {
        if (mysqli_num_rows($ketqua) > 0) {
            while ($row = mysqli_fetch_array($ketqua)) {
                echo "<tr>";
                echo "<td>" . $row['maDonHang'] . "</td>";
                echo "<td>" . $row['tenSanPham'] . "</td>";
                echo "<td>" . $row['sDT'] . "</td>";
                echo "<td>" . $row['tenKH'] . "</td>";
                echo "<td>" . $row['gia'] . " VND</td>";

                echo "<td>" . $row['soLuong'] . "</td>";
                echo "<td>" . $row['diaChiKH'] . "</td>";
                echo "<td>" . $row['lyDo'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center;'>Đơn hàng không tồn tại</td></tr>";
        }
    } else {
        echo 'Lỗi truy vấn: ' . mysqli_error($link);
    }
    mysqli_close($link);
}

    public function xuatLoHang($sql)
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
                // Add an extra column with an input field
                echo '<td><input type="text" name="extraInput[' . $row['lyDo'] . ']" value="" /></td>';
                echo "</tr>";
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