<?php
session_start();
include "auth/dhc.php"; // your database connection

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get data from form
    $fname   = $_POST['fname'] ?? '';
    $lname   = $_POST['lname'] ?? '';
    $birth   = $_POST['bith'] ?? ''; // make sure table column is 'birth' or rename it
    $phone   = $_POST['phone'] ?? '';
    $email   = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';

    // Basic validation
    if (empty($fname) || empty($lname)) {
        $_SESSION['error'] = "First and Last Name are required.";
        header("Location: borrowers.php");
        exit;
    }

    // Prepare and insert into database
    $stmt = $conn->prepare("
        INSERT INTO borrower (fname, lname, bith, phone, email, address)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $fname, $lname, $birth, $phone, $email, $address);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Borrower added successfully!";
    } else {
        $_SESSION['error'] = "Failed to add borrower: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: borrower.php");
    exit;
}
?>
