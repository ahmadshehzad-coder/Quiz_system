<?php
// (Optional) You can include your session check here
// include("../Backend/conn.php");
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header("Location: ../index.php");
//     exit;
// }
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | Quiz App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fa;
    }

    .sidebar {
        height: 100vh;
        background-color: #343a40;
        color: white;
        position: fixed;
        width: 240px;
    }

    .sidebar a {
        color: #adb5bd;
        display: block;
        padding: 12px 20px;
        text-decoration: none;
        font-size: 15px;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background-color: #495057;
        color: white;
        border-left: 4px solid #0d6efd;
    }

    .main-content {
        margin-left: 240px;
        padding: 20px;
    }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center mb-4">Quiz Admin</h4>
        <a href="#" class="active">🏠 Dashboard</a>
        <a href="../frontend/createquiz.php">📝 Create Quizzes</a>
        <a href="#">👩‍🎓 Students</a>
        <a href="#">👨‍🏫 Teachers</a>
        <a href="#">📊 Results</a>
        <a href="#">⚙️ Settings</a>
        <hr>
        <!-- <a href="../index.php" class="text-danger"> Logout</a> -->
        <a href="logout.php" class="text-white text-decoration-none"> 🚪 Log out</a>

    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <h2 class="mb-4">Admin Dashboard</h2>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5>Total Students</h5>
                            <h3 class="text-primary">120</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5>Total Quizzes</h5>
                            <h3 class="text-success">25</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5>Total Teachers</h5>
                            <h3 class="text-warning">10</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5>Active Users</h5>
                            <h3 class="text-danger">45</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Recent Quiz Attempts
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Quiz Title</th>
                                <th>Score</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Ali Ahmed</td>
                                <td>HTML Basics</td>
                                <td>85%</td>
                                <td>2025-10-06</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Sana Khan</td>
                                <td>JavaScript Intro</td>
                                <td>90%</td>
                                <td>2025-10-05</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Usman Malik</td>
                                <td>PHP Quiz</td>
                                <td>78%</td>
                                <td>2025-10-04</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>