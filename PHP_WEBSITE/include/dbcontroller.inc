<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    class dbcontroller{
        private $conn;
        public function __construct($host, $user, $pass, $db)
        {
            $this->conn = new mysqli(
            $host,
            $user,
            $pass,
            $db
            );
            if ($this->conn->connect_errno) {
                die('Connection failed');
            } else {

            }
            return $this->conn;
        }
        public function cleanUp($val)
        {
            $val = str_replace('"', "", $val);
            $val = str_replace("'", "", $val);
            $val = trim($val);
            return $val;
        }
        public function uploadImage($temp, $dest)
        {
        if (move_uploaded_file($temp, $dest))
        {
        echo "Image moved to folder";
        } else {
        $this->logError($this->conn->error);
        }
        }
        private function logError($error) {
            if($error){
            error_log("SQL Error: $error".PHP_EOL, 3, "logs/errors.log");
            } else{
            exit("failed error log");
                }
        }
        public function contactQuery ($contactsql, $name, $subject, $description) {
        $stmt = $this->conn->prepare($contactsql);

        if(!$stmt) {
            $this->logError($this->conn->error);
//            exit("error on contact query");
        }
        $stmt->bind_param("sss",$name,$subject,$description);
        $stmt->execute();
        return $stmt->affected_rows;
        }

        public function updateRecordDyn($sql, $type, $param)
        {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
        exit("prepare failed: " . $this->conn->error);
        }



        $stmt->bind_param(implode($type), ...$param);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
        return true;
        }
        return false;
        }

        public function eventQuery ($eventsql, $name, $image, $location, $skills, $date, $description) {
            $name = trim($name);
            $location = trim($location);
            $skills = trim($skills);

        $stmt = $this->conn->prepare($eventsql);

        if(!$stmt) {
            $this->logError($this->conn->error);
            //exit("error on event query");
        }else{
        $stmt->bind_param("ssssss",$name, $image, $location, $skills, $date, $description);
        $stmt->execute();
        return $stmt->affected_rows;
    }
        }

        public function getRecords($sql) {
                $result = $this->conn->query($sql);
                if (!$result) {
                    $this->logError($this->conn->error);
                } else{

                $records = [];
                while ($row = $result->fetch_assoc()) {
                    $records[] = $row;
                    }
                }
                return $records;
            }
        public function dropRecord($sql, $image){
            $result = $this->conn->query($sql);
            if (!$result) {
                $this->logError($this->conn->error);
                return "<p>something went wrong</p>";
            } else{
                if(!unlink("images/$image")){
                    $this->logError($this->conn->error);
                }
                return "<p>successfully removed event from database</p>";
            }

        }
}
?>
