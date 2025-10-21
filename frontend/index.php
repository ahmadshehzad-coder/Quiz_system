<?php 
include("../Backend/conn.php");

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- <base href="https://unsplash.com/photos/pXhwzz1JtQU"> -->
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="/frontend/index.php">Quiz App</a>

            <!-- Buttons on the LEFT -->
            <div class="d-flex">

                <button class="btn btn-outline-light me-2" data-bs-toggle="modal" data-bs-target="#singmodel">
                    Sign up
                </button>

                <button class="btn btn-outline-light me-2" data-bs-toggle="modal" data-bs-target="#loginmodel">
                    Login
                </button>

                <button class="btn btn-outline-light me-2">
                    <a href="logout.php" class="text-white text-decoration-none">Log out</a>
                </button>

            </div>

            <!-- Navbar toggler for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <?php include('heroSection.php'); ?>



    <?php include('cards.php'); ?>
    <?php include('whychoosus.php'); ?>
    <?php include('topscore.php'); ?>




    <?php
    include("../frontend/footer.php");
?>
    <!-- singmodel -->


    <!-- Modal -->
    <div class=" modal fade" id="singmodel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Register Your Self First</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="../Backend/signup.php" method="POST">

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="exampleFormControlInput1" name="name"
                                placeholder="Enter Your Full Name">
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Email</label>
                            <input type="email" class="form-control" id="exampleFormControlInput1" name="email"
                                placeholder="Enter Your Email">
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="exampleFormControlInput1" name="phone"
                                placeholder="Enter Your Phone">
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Choose Your Type</label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="Admin">Admin</option>
                                <option value="User">User</option>
                                <option value="Student">Student</option>
                                <option value="Teacher">Teacher</option>
                            </select>
                        </div>



                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Password</label>
                            <input type="password" class="form-control" id="exampleFormControlInput1" name="password"
                                placeholder="Enter Your Password">
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label"> Confirm Password</label>
                            <input type="password" class="form-control" id="exampleFormControlInput1" name="cpassword"
                                placeholder="Enter Your Confirm Password">
                        </div>


                </div>
                <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button> -->
                    <button type="buttion" class="btn btn-primary">Register</button>
                </div>
                </form>
            </div>
        </div>
    </div>



    <!-- // loginmodel -->

    <!-- Modal -->
    <div class=" modal fade" id="loginmodel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Login Here</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="../Backend/login.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter Your Name"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Choose Your Type</label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="Admin">Admin</option>
                                <option value="User">User</option>
                                <option value="Student">Student</option>
                                <option value="Teacher">Teacher</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Enter Your Password" required>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>







        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
        </script>
</body>

</html>