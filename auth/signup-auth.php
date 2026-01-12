
<?php
session_start();
include "dhc.php";

$message = "";

if (isset($_POST['register'])) {

    // GET DATA
    $full_name = $_POST['fname'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $age       = $_POST['age'] ?? '';
    $sex       = $_POST['sex'] ?? '';
    $username  = $_POST['username'] ?? '';
    $email     = $_POST['email'] ?? '';
    $password  = $_POST['password'] ?? '';
    $role      = $_POST['role'] ?? 'borrower'; // <-- get role from form

    // IMAGE UPLOAD
    $uploadDir = __DIR__ . "/uploads/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }

    // VALIDATION
    if (empty($full_name) || empty($age) || empty($phone) || empty($username) || empty($password)) {
        $message = "All required fields must be filled";
    } else {

        // HASH PASSWORD
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // INSERT INTO DB
        $stmt = $conn->prepare("
            INSERT INTO users 
            (fname, phone, sex, age, image, email, role, username, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param(
            "sssssssss",
            $full_name,
            $phone,
            $sex,
            $age,
            $imageName,
            $email,
            $role,
            $username,
            $hashedPassword
        );

        if ($stmt->execute()) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            header("Location: login.php");
            exit();
        } else {
            $message = "Username or email already exists";
        }
    }
}
?>