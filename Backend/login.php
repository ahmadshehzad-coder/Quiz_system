<?php
include("../Backend/conn.php");

// Select your database
$conn->select_db("quiz");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    // Prepare SQL query to get user
    $sql = "SELECT * FROM signup WHERE name = ? AND role = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $name, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // ✅ Redirect based on role using switch-case
            switch ($user['role']) {
                case 'Admin':
                    echo "<script>alert('Welcome Admin!'); window.location='../frontend/admin.php';</script>";
                    break;

                case 'User':
                    echo "<script>alert('Welcome User!'); window.location='../frontend/user.php';</script>";
                    break;

                case 'Student':
                    echo "<script>alert('Welcome Student!'); window.location='../frontend/student.php';</script>";
                    
                    break;

                case 'Teacher':
                    echo "<script>alert('Welcome Teacher!'); window.location='../frontend/teacher.php';</script>";
                    break;

                default:
                    echo "<script>alert('Unknown role!'); window.location='../frontend/index.php';</script>";
                    break;
            }
        } else {
            echo "<script>alert('Incorrect password!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('User not found!'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>