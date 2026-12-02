<?php

include_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    
    $email = $_POST['email'];
    
    $pass  =$_POST['pass'];


    $sql = $conn->prepare("select full_name, password from project_emp where email=?");


    $sql->bind_param("s",$email);

    $sql->execute();

    $sql->bind_result($name,$password);

    $sql->fetch();

    if(password_verify($pass,$password)){

    $_SESSION['user']=$name;

     header('location:dashboard.php');


    }

    

    
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Login</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

    <main>

        <h3 class="text-center my-5">Login Form</h3>

        <div class="container col-md-5 col-lg-4 border rounded shadow p-5 my-3">

            <form action="" method="POST">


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
                        login
                    </button>

                </div>

               

            </form>

        </div>

    </main>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>