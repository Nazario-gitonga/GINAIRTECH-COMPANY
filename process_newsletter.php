<?php
include 'db_connect.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    
    $sql = "INSERT INTO newsletter_subscribers (email) VALUES ('$email')";
    
    if ($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        if ($conn->errno == 1062) { 
            echo "already_subscribed";
        } else {
            echo "error";
        }
    }
    
    $conn->close();
}
?>