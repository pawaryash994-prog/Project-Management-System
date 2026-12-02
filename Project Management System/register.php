<?php

include_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name  = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $pass  = password_hash($_POST['pass'], PASSWORD_DEFAULT);


    $sql = $conn->prepare("
            INSERT INTO project_emp
            (full_name, email, user_name, password)
            VALUES (?, ?, ?, ?)");


    $sql->bind_param("ssss", $name, $email, $username, $pass);

    if ($sql->execute()) {

        echo "<script>
                alert('Registration Successful');
                window.location.href='login.php';
            </script>";

        exit();
    } else {

        echo "<script>
                alert('Registration Failed: Email or Username may already exist');
            </script>";
    }

    $sql->close();
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Register</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

    <main>

        <h3 class="text-center my-5">Registration Form</h3>

        <div class="container col-md-5 col-lg-4 border rounded shadow p-5 my-3">

            <form action="" method="POST">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>

                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        placeholder="Enter Full Name"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        placeholder="Enter Email"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">User Name</label>

                    <input
                        type="text"
                        class="form-control"
                        name="username"
                        placeholder="Enter Username"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        class="form-control"
                        name="pass"
                        placeholder="Enter Password"
                        required>
                </div>

                <div class="text-center mt-4">

                    <button
                        type="submit"
                        class="btn btn-primary w-100">
                        submit
                    </button>

                </div>

                <p class="text-center mt-3">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

            </form>

        </div>

    </main>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>