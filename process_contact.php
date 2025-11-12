<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $service = $conn->real_escape_string($_POST['service']);
    $message = $conn->real_escape_string($_POST['message']);
    
    $sql = "INSERT INTO contacts (name, phone, email, service, message) 
            VALUES ('$name', '$phone', '$email', '$service', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        // Send WhatsApp message
        $whatsappMessage = "Hello, my name is $name. I'm interested in $service. $message. My phone number is $phone and email is $email.";
        $whatsappUrl = "https://wa.me/254743711317?text=" . urlencode($whatsappMessage);
        
        // Redirect to WhatsApp
        header("Location: " . $whatsappUrl);
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
}
?>