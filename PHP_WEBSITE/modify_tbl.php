<?php

    include_once('include/dbcontroller.inc');
    include_once('include/config.inc');
    $db = new dbcontroller(HOST, USER, PASS, DB);
    $sql = "SELECT * from event";
    if(!$db->getRecords($sql)){


    } else{
        $results = $db->getRecords($sql);
    }
    $title = "Event Table";
    include('include/header.inc');
    include('include/nav.inc');
?>

<table class="modifytable">
<tr>
<th>Id</th>
<th>Name</th>
<th>Date</th>
<th>Location</th>
<th>Skills</th>
<th>Description</th>
<th>Image</th>
<th colspan="2">Make Changes</th>
</tr>

<?php
$confirm = "confirm";
foreach ($results as $row) {
echo "<tr>";
echo "<td>{$row['id']}</td>";
echo "<td>{$row['name']}</td>";
echo "<td>{$row['date']}</td>";
echo "<td>{$row['location']}</td>";
echo "<td>{$row['skills']}</td>";
echo "<td>{$row['description']}</td>";
echo "<td><img class='portrait' src='images/{$row['image']}' alt='{$row['name']}'></td>";
echo "<td><a href='insert_event.php?id={$row['id']}'>Update</a></td>";
echo "<td><a href='display.php?id={$row['id']}&confirm=$confirm'>Delete</a></td>";
}

echo "</table>";

    include('include/footer.inc');

?>
