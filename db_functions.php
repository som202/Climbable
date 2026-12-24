<?php
//$data parameter is column in users table in db
//this function expects that the calling script already opened db connection (initialized $conn) -> connection has to be closed in the calling script after usage
function uid_get_data($uid,$data) {
    if ($data !== "username" && $data !== "name" && $data !== "about" &&
        $data !== "is_public" && $data !== "is_admin" && $data !== "picture_file") {
        die("Specified data column doesn't exist in db");
    }
    global $conn;
    
    $stmt = $conn->prepare("SELECT $data FROM users WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    $stmt->close();
    if ($res->num_rows === 1) {
        $row = $res->fetch_assoc();
        //db connection is gonna be closed in the main script, because this function can be called multiple times
        return $row[$data];
    }
    else {
        $conn->close();
        die("User with specified id doesn't exist in the database");
    }
}

//function for inserting data into posts table
//similar to the function above, connection to db has to be opened in the calling script
function insert_post_data($user_id,$grade,$name,$location,$description,$video_file) {
    
    global $conn;
    $stmt = $conn->prepare("INSERT INTO posts (user_id,grade,name,location,description,video_file) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("isssss",$user_id,$grade,$name,$location,$description,$video_file);
    $stmt->execute();
    $stmt->close();
    
}
?>