<?php

include("class/clstmdt.php");

$p = new admin();
$link = $p->connect();

// Create a new XML document
$xmlDoc = new DOMDocument('1.0', 'UTF-8');
$xmlRoot = $xmlDoc->createElement('Users');
$xmlDoc->appendChild($xmlRoot);

// Retrieve user data from the database
//Nếu muốn xuất hết trên db thì select * from thôi
$sql = "SELECT LoginId, UserName, Mail, UserRole, Male, DATE_FORMAT(BirthDate, '%Y/%m/%d') as BirthDate, Address  FROM M_User WHERE Deleted = 0";
$result = mysqli_query($link, $sql);

if ($result) {

    while ($row = mysqli_fetch_assoc($result)) {
        $userNode = $xmlDoc->createElement('User');

        foreach ($row as $key => $value) {
            // Thay đổi giá trị của UserRole và Male theo yêu cầu
            if ($key === 'UserRole') {
                $value = ($value == 9) ? 'Admin' : (($value == 0) ? 'User' : $value);
            }
            if ($key === 'Male') {
                $value = ($value == 0) ? '男性' : (($value == 1) ? '女性' : $value);
            }
            // Chuyển đổi định dạng ngày
            if ($key === 'BirthDate') {
                $value = str_replace('-', '/', $value);
            }
            $userNode->appendChild($xmlDoc->createElement($key, $value));
        }

        $xmlRoot->appendChild($userNode);
    }

    // Set the appropriate headers for downloading the XML file
    header('Content-Type: application/xml');
    header('Content-Disposition: attachment; filename="users.xml"');

    // Output the XML content
    echo $xmlDoc->saveXML();
} else {
    echo 'Error fetching user data: ' . mysqli_error($link);
}

mysqli_close($link);
?>
