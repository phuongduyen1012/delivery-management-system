<?php
// Ensure that the search keyword is provided
if(isset($_GET['search'])) {
    $KEYs = $_GET['search'];
    // $KEY = trim($_GET['search']);
    $normalizedKEY = preg_replace('/\s+/', ' ', $KEYs); // Replace consecutive spaces with a single space
    $KEY = trim($normalizedKEY);

    // Connect to the database
    $mysqli = new mysqli("localhost", "root", "", "tmdt");
    $mysqli->set_charset("utf8mb4");

    // Check the database connection
    if ($mysqli->connect_errno) {
        echo "Connect failed " . $mysqli->connect_error;
        exit();
    }

    // Define the SQL query to fetch data based on the search keyword
    // DATE_FORMAT(BirthDate, '%Y-%m-%d') as để khi xuất không có giờ
    $query = "SELECT LoginId, UserName, Mail, UserRole, Male, DATE_FORMAT(BirthDate, '%Y/%m/%d') as BirthDate, Address FROM m_user 
              WHERE Deleted = 0 AND ( 
                  LoginId LIKE '%$KEY%' OR 
                  UserName LIKE '%$KEY%' OR 
                  Mail LIKE '%$KEY%' OR 
                  (UserRole = 9 AND 'Admin' LIKE '%$KEY%') OR 
                  (UserRole = 0 AND 'User' LIKE '%$KEY%') OR 
                  (Male = 0 AND N'男性' LIKE '%$KEY%') OR  
                  (Male = 1 AND N'女性' LIKE '%$KEY%') OR  
                  DATE_FORMAT(BirthDate, '%Y/%m/%d') LIKE '%$KEY%' OR 
                  Address LIKE '%$KEY%'
              )";
    
    // Execute the query
    $result = $mysqli->query($query);
    
    // Check if the query executed successfully
    if ($result) {
        // Check if there are any records found
        if ($result->num_rows > 0) {
            // Create a new XML document
            $dom = new DOMDocument('1.0', 'utf-8');
            $root = $dom->createElement('users');
            $dom->appendChild($root);

            // Loop through the database results and create XML elements
            // while ($row = $result->fetch_assoc()) {
            //     $userXML = $dom->createElement('user');
            //     foreach (['LoginId', 'UserName', 'Mail', 'UserRole', 'Male', 'BirthDate', 'Address'] as $field) {
            //         $userXML->appendChild($dom->createElement($field, $row[$field]));
            //     }
            //     $root->appendChild($userXML);
            // }
            while ($row = $result->fetch_assoc()) {
                $userXML = $dom->createElement('user');

                // Convert UserRole and Male fields to their corresponding values
                $userRole = ($row['UserRole'] == 0 ? 'User' : 'Admin');
                $male = ($row['Male'] == 1 ? '女性' : '男性');

                // Append other fields
                foreach (['LoginId', 'UserName', 'Mail', 'UserRole', 'Male', 'BirthDate', 'Address'] as $field) {
                    // Special handling for UserRole and Male fields
                    $value = ($field == 'UserRole' ? $userRole : ($field == 'Male' ? $male : $row[$field]));
                    $userXML->appendChild($dom->createElement($field, $value));
                }
                $root->appendChild($userXML);
            }

            // Set appropriate headers for XML download
            header('Content-type: application/xml');
            header('Content-Disposition: attachment; filename="xmlTimKiem.xml"');

            // Output the XML content
            echo $dom->saveXML();
        } else {
            // No records found
            // echo "No records found matching the search criteria.";
            $dom = new DOMDocument('1.0', 'utf-8');
            $root = $dom->createElement('message', 'キーワードに一致する情報は見つかりませんでした '.$KEY.'');
            $dom->appendChild($root);

            // Set appropriate headers for XML download
            header('Content-type: application/xml');

            // Output the XML content
            echo $dom->saveXML();
        }
    } else {
        // Error in executing the query
        echo "Error executing the database query: " . $mysqli->error;
    }

    // Close the database connection
    $mysqli->close();
} else {
    // No search keyword provided
    echo 'No search keyword provided.';
}
?>
