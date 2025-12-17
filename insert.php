<?php
$conn = mysqli_connect("localhost", "root", "", "feedback");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['name'];
    $roll_no = $_POST['roll_no'];
    $branch  = $_POST['branch'];
    $email   = $_POST['email'];
    $rating  = $_POST['rating'];
    $message = $_POST['message'];

    $sql = "INSERT INTO feedback (name, roll_no, branch, email, rating, message)
            VALUES ('$name', '$roll_no', '$branch', '$email', '$rating', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "Feedback submitted successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
