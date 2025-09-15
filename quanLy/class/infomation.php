<?php
include_once('database.php');
?>

<?php
class Infomation
{
    //Kết nói db
    private $db;
    public function __construct()
    {
        $this->db = new Database();
    }

    // //Hiện
    // public function getAll()
    // {
    //     $sql = "SELECT * FROM m_user WHERE Deleted = 0";
    //     $result = $this->db->select($sql);
    //     if ($result && $result->num_rows > 0) {
    //         return $result;
    //     } else {
    //         return false;
    //     }
    // }
    public function getUserByID($id)
    {
        $sql = "SELECT * FROM shipper WHERE maShipper = " . $id;
        return $this->db->select($sql) ? $this->db->select($sql) : false;
    }

    // public function getSearchPaginated($KEYs, $start, $pre_page)
    // {
    //     $normalizedKEY = preg_replace('/\s+/', ' ', $KEYs); // Replace consecutive spaces with a single space
    //     $normalizedKEY = trim($normalizedKEY); // Trim spaces at the beginning and end

    //     $sql = "SELECT * FROM shipper
    //             WHERE Deleted = 0 AND (
    //             LoginId LIKE N'%$normalizedKEY%'
    //             OR UserName LIKE N'%$normalizedKEY%'
    //             OR Mail LIKE N'%$normalizedKEY%'
    //             OR (UserRole = 9 AND 'Admin' LIKE N'%$normalizedKEY%')
    //             OR (UserRole = 0 AND 'User' LIKE N'%$normalizedKEY%')
    //             OR (Male = 0 AND N'Nam' LIKE N'%$normalizedKEY%')
    //             OR (Male = 1 AND N'Nữ' LIKE N'%$normalizedKEY%')
    //             OR DATE_FORMAT(BirthDate, '%Y/%m/%d') LIKE N'%$normalizedKEY%'
    //             OR Address LIKE N'%$normalizedKEY%'
    //             )
    //             LIMIT $start, $pre_page";
    //     $result = $this->db->select($sql);

    //     if (!$result) {
    //         return false;
    //     }
    //     return $result;
    // }
    public function getSearchPaginated($KEYs, $start, $pre_page)
{
    $normalizedKEY = preg_replace('/\s+/', ' ', $KEYs); // Replace consecutive spaces with a single space
    $normalizedKEY = trim($normalizedKEY); // Trim spaces at the beginning and end

    $sql = "SELECT * FROM shipper
            WHERE Deleted = 0 AND (
            maShipper LIKE '%$normalizedKEY%'
            OR tenShipper LIKE N'%$normalizedKEY%'
            OR sDT LIKE '%$normalizedKEY%'
            OR email LIKE '%$normalizedKEY%'
            OR diaChi LIKE N'%$normalizedKEY%'
            OR gioiTinh = 0 AND N'Nam' LIKE '%$normalizedKEY%'
            OR gioiTinh = 1 AND N'Nữ' LIKE '%$normalizedKEY%'
            OR khuVucPhuTrach LIKE N'%$normalizedKEY%'
            OR password LIKE '%$normalizedKEY%'
            )
            LIMIT $start, $pre_page";
    $result = $this->db->select($sql);

    if (!$result) {
        return false;
    }
    return $result;
}



    // public function getNumRowSeach($KEYs)
    // {
    //     $KEY = trim($KEYs);

    //     $sql = "SELECT * FROM shipper
    //     WHERE Deleted = 0 and ( LoginId LIKE N'%$KEY%'
    //     OR UserName LIKE N'%$KEY%'
    //     OR Mail LIKE N'%$KEY%'
    //     OR (UserRole = 9 AND 'Admin' LIKE N'%$KEY%')
    //     OR (UserRole = 0 AND 'User' LIKE N'%$KEY%')
    //     OR (Male = 0 AND N'男性' LIKE N'%$KEY%')
    //     OR (Male = 1 AND N'女性' LIKE N'%$KEY%')
    //     OR DATE_FORMAT(BirthDate, '%Y/%m/%d') LIKE N'%$KEY%'
    //     OR Address LIKE N'%$KEY%'
    //     )";

    //     $result = $this->db->get_NumRow($sql);
    //     if ($result) {
    //         return $result;
    //     }
    // }
    public function getNumRowSeach($KEYs)
{
    $KEY = trim($KEYs);

    $sql = "SELECT COUNT(*) as total FROM shipper
    WHERE Deleted = 0 AND (
    maShipper LIKE '%$KEY%'
    OR tenShipper LIKE '%$KEY%'
    OR sDT LIKE '%$KEY%'
    OR email LIKE '%$KEY%'
    OR diaChi LIKE '%$KEY%'
    OR gioiTinh = 0 AND N'Nam' LIKE '%$KEY%'
    OR gioiTinh = 1 AND N'Nữ' LIKE '%$KEY%'
    OR khuVucPhuTrach LIKE '%$KEY%'
    OR password LIKE '%$KEY%'
    )";

    $result = $this->db->get_NumRow($sql);
    if ($result) {
        return $result['total'];
    }
}

    public function getPaginatedUsers($start, $pre_page)
    {
        $query = "SELECT * FROM shipper WHERE Deleted = 0 LIMIT $start, $pre_page ";
        $result = $this->db->select($query);

        if (!$result) {
            return false;
        }
        return $result;
    }

    public function getNumRow()
    {
        $sql = "SELECT * from shipper where Deleted = 0";
        $result = $this->db->get_NumRow($sql);
        if ($result) {
            return $result;
        }
    }
    public function getUserByID2($id)
    {
        $userSql = "SELECT * FROM shipper WHERE maShipper = " . $id;
        $userResult = $this->db->select($userSql);

        // $periodSql = "SELECT * FROM m_user_period WHERE maShipper = " . $id;
        // $periodResult = $this->db->select($periodSql);

        $userData = ($userResult && $userResult->num_rows > 0) ? mysqli_fetch_assoc($userResult) : false;
        // $periodData = ($periodResult && $periodResult->num_rows > 0) ? $periodResult : false;

        // return array("user" => $userData, "periods" => $periodData);
        return array("user" => $userData);

    }

}