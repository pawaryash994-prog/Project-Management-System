<?php
include "db.php";
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = $conn->prepare("select * from project where id = ?");
    $sql->bind_param("i", $id);
    $sql->execute();
    $user = $sql->get_result()->fetch_assoc();
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $descrip=$_POST["descrip"];
    $status=$_POST["status"];
    $date=$_POST["date"];
    $edate = $_POST["edate"];


    $sql = $conn->prepare("update project set project_name = ?, description = ?,status = ?, start_date = ? , end_date = ? where id = ?");

    $sql->bind_param("sssssi", $name,$descrip,$status,$date, $edate ,$id);
    $sql->execute();
    if (empty($name) || empty($descrip) || empty($status) || empty($date) || empty($edate)) {
        echo "<script> alert('feild is require')</script>";
    }  else {
        header('Location:dashboard.php');
    }
}


?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Edit-employee</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
</head>

<body>
    <header>
        <!-- place navbar here -->
    </header>
    <main>
        <div
            class="container text-center my-4">
            <h2>Update Project Details</h2>
        </div>
        <div
            class="container col-5 shadow border rounded p-5 my-4">

            <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Project Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        value="<?= $user["project_name"] ?>" />

                </div>

                <div class="mb-3">
                    <label for="" class="form-label">description</label>
                    <input
                        type="text"
                        class="form-control"
                        name="descrip"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        value="<?= $user["description"] ?>" />

                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Status</label>
                    <select
                        class="form-select form-select-md"
                        name="status"
                        id="">
                        <option selected value="<?= $user["status"] ?>"><?= $user["status"] ?></option>
                        <option value="pending">pending</option>
                        <option value="in-progress">in-progress</option>
                        <option value="completed">completed</option>
                    </select>
                </div>


              

                <div class="mb-3">
                    <label for="" class="form-label">Start Date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        value="<?= $user["start_date"] ?>" />

                </div>
                <div class="mb-3">
                    <label for="" class="form-label">End Date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="edate"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        value="<?= $user["end_date"] ?>" />

                </div>

                <div class="text-center ">
                    <button
                        type="submit"
                        class="btn btn-primary">
                        Insert
                    </button>
                </div>

            </form>
        </div>
    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>