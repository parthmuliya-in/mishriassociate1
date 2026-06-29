<?php

include 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $plan_type = mysqli_real_escape_string($conn, $_POST['plan_type']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO inquiries 
    (full_name, email, phone, plan_type, message)
    VALUES
    ('$full_name','$email','$phone','$plan_type','$message')";

    if(mysqli_query($conn, $sql)){

        echo "
        <script>
            alert('Message Sent Successfully');
            window.location.href='index.php';
        </script>
        ";

    } else {

        echo "Error";

    }

}

?>