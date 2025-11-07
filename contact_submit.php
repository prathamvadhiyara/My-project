<?php
// contact_submit.php

// 1. Database connection details
$servername = "localhost";
$username = "root";      // change if your MySQL username is different
$password = "";          // change if you have a password set
$dbname = "details";

// 2. Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 4. Get form data securely
$first_name        = htmlspecialchars($_POST['first_name']);
$last_name         = htmlspecialchars($_POST['last_name']);
$email             = htmlspecialchars($_POST['email']);
$phone_number      = htmlspecialchars($_POST['phone_number']);
$organization      = htmlspecialchars($_POST['organization']);
$preferred_contact = htmlspecialchars($_POST['preferred_contact']);
$inquiry_type      = htmlspecialchars($_POST['inquiry_type']);
$image_reference   = htmlspecialchars($_POST['image_reference']);
$budget_range      = htmlspecialchars($_POST['budget_range']);
$message           = htmlspecialchars($_POST['message']);
$priority          = htmlspecialchars($_POST['priority']);
$newsletter        = isset($_POST['newsletter']) ? "Yes" : "No";

// 5. Prepare and insert into DB
$sql = "INSERT INTO contact_form 
    (first_name, last_name, email, phone_number, organization, preferred_contact, inquiry_type, image_reference, budget_range, message, priority, newsletter)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssssss", 
    $first_name, $last_name, $email, $phone_number, $organization, 
    $preferred_contact, $inquiry_type, $image_reference, 
    $budget_range, $message, $priority, $newsletter
);

if ($stmt->execute()) {
    echo "
    <body style='font-family: Arial; background:#1C1B1F; color:#E6E1E5; text-align:center; padding:50px;'>
        <h1>✅ Thank You, $first_name!</h1>
        <p>Your message has been received successfully.</p>
        <a href='contact.html' style='color:#D0BCFF; text-decoration:none;'>Go Back</a>
    </body>
    ";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
