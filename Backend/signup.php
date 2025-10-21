<?php
include("../Backend/conn.php");

// check if form is submited
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // Password confirmation
    if ($password !== $cpassword) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit;
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // ✅ 4. Prepare and insert data
    $sql = "INSERT INTO signup (name, email, phone, role, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $phone, $role, $hashedPassword);
    $stmt->execute();

    echo "<script>alert('Registration successful!'); window.location='../frontend/index.php';</script>";

    $stmt->close();
    $conn->close();
}