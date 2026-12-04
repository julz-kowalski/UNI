<?php
require_once("include/dbcontroller.inc");
require_once("include/config.inc");
$db = new dbcontroller(HOST,USER,PASS,DB);

$name = $_POST['name'];
$description = $_POST['description'];
$location = $_POST['location'];
$skills = $_POST['skills'];
$date = $_POST['date'];

$image = $_FILES['image']['name'];
$temp = $_FILES['image']['tmp_name'];
$error = $_FILES['image']['error'];

$response = "Failed to add event";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "UPDATE event SET ";


    $type = [];
    $param = [];
    $field = [];
    foreach($_POST as $var => $val){
        if(!empty($val)){
            if(str_contains($val, ".jpg") or str_contains($val, ".png") ){
                $db->uploadImage($temp, $val);
            }
            $val = $db->cleanUp($val);

            $type[] = "s";
            $param[] = $val;
            $field[]= "$var = ?";
        }
        continue;
    }
    $type[] = "i";
    $param[] = $id;

    $sql .= implode(',',$field);
    $sql .= " WHERE `id` = ?";
    $update = $db->updateRecordDyn($sql,$type,$param);


    // if (!empty($_POST['name'])) {
    // $name = $_POST['name'];
    // $type[]= 's';
    // $param[] = $name;
    // $field[] = "name = ?";
    // }
    // if (!empty($_POST['location'])) {
    // $caption = $_POST['location'];
    // $type[]= 's';
    // $param[] = $location;
    // $field[] = "location = ?";
    // }
    // if (!empty($_FILES['image']['name'])) {
    // $image = 'images/'.$_FILES['image']['name'];
    // $temp = $_FILES['image']['tmp_name'];
    // $type[]= 's';
    // $param[] = $image;
    // $field[] = "image = ?";
    // }

} else{

    $sql = "INSERT INTO event(name,image,location,skills,date,description)
    VALUES (?,?,?,?,?,?)";
    if ($db->eventQuery($sql, $name, $image, $location, $skills, $date, $description)){
        $response = (int) 2;
           $db->uploadImage($temp, 'images/'.$image);

    }   else{
        $response = (int) 0;
        $db->logError($db->conn->error);
    //    $db->logError();
        }
}



header("Location: index.php?eventresponse=$response");
?>
