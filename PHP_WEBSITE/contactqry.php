<?php
require_once("include/dbcontroller.inc");
require_once("include/config.inc");


$db = new dbcontroller(HOST,USER,PASS,DB);

$name = $_POST['name'];
$subject = $_POST['subject'];
$description = $_POST['description'];



$sql = "INSERT INTO contact_us(name,subject,description)
    VALUES (?,?,?)";
if ($db->contactQuery($sql, $name, $subject, $description)) {
            #succeeded
            $response = (int) 1;
        } else {
            $response = (int) 0;
            $db->logError($db->conn->error);
}
header("Location: index.php?response=$response");
?>
