
<?php

    $title = "Home";
    include("include/header.inc");
    include("include/nav.inc");


require_once( 'include/config.inc' );
require_once( 'include/dbcontroller.inc' );

$db = new dbcontroller(HOST,USER,PASS,DB);
$sql = "SELECT `id`,`name`,`image`,`location`,`date`,`skills` FROM `event`";
$records = $db->getRecords($sql);

// query responses
if(isset($_GET['response'])){
    $response = $_GET['response'];
    switch($response){
        case 0:
            echo"<p>failed!</p><br>";
            break;
        case 1:
            echo"<p>Messsage Sent!</p><br>";
            break;
        case 2:
            echo"<p>Event Added!</p><br>";
            break;
        case 3:
            echo"<p>Event Removed!</p><br>";
            break;
        default:
            break;
    }
    // unset($_GET['response']);
}

echo "<section>
    <h1>Events:</h1>
        <div class='eventlist'>";


foreach ($records as $row) {
    $id = (int) $row['id'];
    $name = $row['name'];
    $image = $row['image'];


    echo "<div>";
    echo "<h2> <a href= 'display.php?id={$row['id']}'>$name</a> </h2>";
    echo "<img src='images/$image' alt='$name'></img>";
//     echo "<p>Location: $location<br>";
//     echo "Date: $date<br>";
//     echo "Skills: $skills</p><br></div>";
    echo"</div>";
    }
    echo"
        </div>
</section>";


    include("include/footer.inc");
?>
