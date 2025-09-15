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
    // 11111public function getRecords($offset, $limit)
    // {
    //     $con = $this->connect();

    //     // Assuming you have a table named 'your_table', adjust the query accordingly
    //     $query = "SELECT * FROM shipper WHERE Deleted = '0' LIMIT $offset, $limit";


    //     $result = mysqli_query($con, $query);

    //     // Check for errors in the query execution
    //     if (!$result) {
    //         echo 'Query error: ' . mysqli_error($con);
    //         exit();
    //     }

    //     // Fetch and return the records
    //     $records = [];
    //     while ($row = mysqli_fetch_assoc($result)) {
    //         $records[] = $row;
    //     }

    //     return $records;
    // }
    // 222222public function getTotalRecords()
    // {
    //     $con = $this->connect();

    //     // Assuming you have a table named 'your_table', adjust the query accordingly
    //     $query = "SELECT COUNT(*) as total FROM shipper where Deleted = '0'";

    //     $result = mysqli_query($con, $query);

    //     // Check for errors in the query execution
    //     if (!$result) {
    //         echo 'Query error: ' . mysqli_error($con);
    //         exit();
    //     }

    //     // Fetch and return the total count
    //     $row = mysqli_fetch_assoc($result);
    //     return $row['total'];
    // }
    /* Lỗi khi add kỳ hạn
    public function connect()
{
    $this->con = mysqli_connect("localhost", "root", "");

    if (!$this->con) {
        die('Không kết nối được csdl: ' . mysqli_connect_error());
    }

    mysqli_select_db($this->con, "tmdt");
    mysqli_query($this->con, "SET NAMES UTF8");

    return $this->con;
}*/



//Ma hoa
public function xuatUser($sql)
{
    $link = $this->connect(); // Lấy kết nối CSDL
    $ketqua = mysqli_query($link, $sql);

    if ($ketqua) {
        while ($row = mysqli_fetch_array($ketqua)) {
            $maShipper = $row['maShipper'];
            $tenShipper = $row['tenShipper'];
            $sDT = $row['sDT'];
            $email = $row['email'];
            $diaChi = $row['diaChi'];
            $gioiTinh = $row['gioiTinh'];
            $khuVucPhuTrach = $row['khuVucPhuTrach'];
            $password = $row['password'];

            $encodedUserId = urlencode($row['maShipper']); // URL encode the maShipper

            echo '
            <tr>
                <td style="text-align: left; font-size: 16px; margin: 5px 0px;">
                    <i class="fa fa-pencil iconEdit" style="color: #ff8f2b; margin-left: 3px; font-size: 16px; cursor: pointer;" data-userid="' . $row['maShipper'] . '"></i>
                    <a href="TrangChu.php?delete='  .$encodedUserId. '" onclick="return confirm(\'Bạn chắc chắn muốn xóa shipper?\')"><i class="fa fa-trash" style="color: red; font-size: 16px;"></i></a>
                    <a href="canhbao.php?maShipper=' . $encodedUserId . '"><button>Cảnh báo</button></a>
                </td>
                <td>
                    <a href="tinhluong1nv.php?maShipper=' . $encodedUserId . '"><button>Tính Lương</button></a>
                </td>
                <td style="max-width: 25px;">' . $maShipper . '</td>
                <td style="max-width: 50px;">' . $tenShipper . '</td>
                <td style="max-width: 110px;">' . $sDT . '</td>
                <td style="max-width: 110px;">' . $email . '</td>
                <td style="max-width: 130px;">' . $diaChi . '</td>
                <td>' . ($row['gioiTinh'] == 1 ? 'Nữ' : 'Nam') . '</td>
                <td style="max-width: 130px;">' . $khuVucPhuTrach . '</td>
                <td style="max-width: 130px;">' . $password . '</td>
            </tr>';
        }
    } else {
        echo 'Lỗi truy vấn: ' . mysqli_error($link);
    }
    mysqli_close($link);
}


    public function themxoasua($sql)
    {
        $link = $this->connect();
        $result = mysqli_query($link, $sql);

        if ($result) {
            return 1;
        } else {
            return 0;
        }
        mysqli_close($link);
    }

    public function mysqli_insert_id()
    {
        $link = $this->connect();
        return mysqli_insert_id($link);
    }
    public function deleteUser()
{
    if (isset($_GET['delete'])) {
        $maShipper = $_GET['delete'];
        $link = $this->connect();
        $sql = "UPDATE shipper SET Deleted = 1 WHERE maShipper = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "s", $maShipper);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "<script>alert('Đã xóa thành công!');</script>";
            echo "<script>window.location.href='TrangChu.php';</script>";
        } else {
            echo 'Xóa thất bại!';
        }

        mysqli_stmt_close($stmt);
        mysqli_close($link);
    }
}

    // // Chỉnh sửa
    // public function getUserInfo($maShipper)
    // {
    //     $link = $this->connect(); // Establish database connection
    //     $sql = "SELECT * FROM shipper WHERE maShipper = $maShipper"; // Query to fetch user information

    //     $result = mysqli_query($link, $sql);

    //     if ($result) {
    //         $userInfo = mysqli_fetch_assoc($result);
    //         mysqli_free_result($result);
    //         // Do not close the connection here, as you want to use it outside this function
    //         return $userInfo;
    //     } else {
    //         echo 'Error fetching user information: ' . mysqli_error($link);
    //         // Do not close the connection here, as you want to use it outside this function
    //         return false;
    //     }
    // }



    //! trung ID Không đúng
    // public function isLoginIdExist($loginId)
    // {
    //     $link = $this->connect();

    //     // Xóa khoảng trắng và chuyển đổi sang chữ thường cho LoginId
    //     $cleanedLoginId = mysqli_real_escape_string($link, strtolower(str_replace(' ', '', $loginId)));

    //     // Sử dụng prepared statement để ngăn chặn SQL injection
    //     $sql = "SELECT COUNT(*) FROM shipper WHERE Deleted = 0 AND LOWER(REPLACE(LoginId, ' ', '')) = ?";

    //     $stmt = mysqli_prepare($link, $sql);

    //     if ($stmt) {
    //         mysqli_stmt_bind_param($stmt, "s", $cleanedLoginId);

    //         mysqli_stmt_execute($stmt);

    //         mysqli_stmt_bind_result($stmt, $count);

    //         mysqli_stmt_fetch($stmt);

    //         mysqli_stmt_close($stmt);

    //         return $count > 0; // Trả về true nếu LoginId đã tồn tại, ngược lại trả về false
    //     } else {
    //         // Xử lý lỗi truy vấn
    //         error_log('Lỗi truy vấn: ' . mysqli_error($link));
    //         return false;
    //     }

    //     // Đóng kết nối
    //     mysqli_close($link);
    // }

    //Trùng
    public function isEmailExist($email)
{
    $link = $this->connect();
    $sql = "SELECT COUNT(*) FROM shipper WHERE email = '$email' AND Deleted = 0";
    $result = mysqli_query($link, $sql);

    if ($result) {
        $row = mysqli_fetch_row($result);
        return $row[0] > 0; // Trả về true nếu đã tồn tại email, ngược lại là false
    } else {
        // Xử lý lỗi truy vấn
        error_log('Lỗi truy vấn: ' . mysqli_error($link));
        return false;
    }

    mysqli_close($link);
}
public function isEmailExistForUpdate($email, $maShipper)
{
    $link = $this->connect();
    $sql = "SELECT COUNT(*) FROM shipper WHERE email = '$email' AND maShipper != '$maShipper' AND Deleted = 0";
    $result = mysqli_query($link, $sql);

    if ($result) {
        $row = mysqli_fetch_row($result);
        return $row[0] > 0; // Trả về true nếu đã tồn tại email của người khác, ngược lại là false
    } else {
        // Xử lý lỗi truy vấn
        error_log('Lỗi truy vấn: ' . mysqli_error($link));
        return false;
    }

    mysqli_close($link);
}

}