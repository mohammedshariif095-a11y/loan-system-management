<?php
session_start();
include "dhc.php";

$message = "";

if (isset($_POST['submit'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $message = "Please enter both username and password.";
    } else {

        $stmt = $conn->prepare(
            "SELECT user_id, username, password, role FROM users WHERE username = ?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id']  = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = strtolower(trim($user['role'])); // admin

                header("Location: ../dashboard.php");
                exit;

            } else {
                $message = "Incorrect password.";
            }

        } else {
            $message = "Username not found.";
        }
    }
}
?>
