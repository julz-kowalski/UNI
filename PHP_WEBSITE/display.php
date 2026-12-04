<?php

    $id = $_GET['id'];

    require_once( 'include/config.inc' );
    require_once( 'include/dbcontroller.inc' );
    $db = new dbcontroller(HOST, USER, PASS, DB);
    $sql = "SELECT `name`,`location`,`date`,`skills`,`image`,`description` FROM `event` WHERE `id` = $id";
    $records = $db->getRecords($sql);
    $records = $records[0];

    $location = $records['location'];
    $date = $records['date'];
    $skills = $records['skills'];
    $name = $records['name'];
    $image = $records['image'];
    $description = $records['description'];

    if(!$description){
        $description = "There is no description for this event";
    }

    $title = "name";
    include ("include/header.inc");
    include ("include/nav.inc");
    if(isset($_GET['confirm'])){
        echo"Are you sure you want <br>to delete this event?";
        $confirm = $_GET['confirm'];
        global $confirm;
    }

    echo "<section>";
        echo "<div class = 'display'>";
    if(isset($confirm)){

                echo "<h1>$name</h1>
                <p>Location: $location<br> Date: $date<br> Skills: $skills<br>Description: <br>$description
                <br><img src='images/$image' alt='$name'></img><br>";
                echo "<button><a href='remove_index.php?id=$id&image=$image'>confirm delete</a></button>";
    }else{
            $confirm = "confirm";
            echo "<h1>$name</h1>
            <p>Location: $location<br> Date: $date<br> Skills: $skills<br>Description: <br>$description
            <br><img src='images/$image' alt='$name'></img><br>";
            echo "<button><a href='display.php?id=$id&confirm=$confirm'>delete event</a></button>";
            echo "<button><a href='insert_event.php?id=$id'>&nbsp;Update</a></button>";}
        echo "</div>";
    echo"</section>";

    include ("include/footer.inc");
?>
