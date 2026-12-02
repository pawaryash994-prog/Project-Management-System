<?php


include 'db.php';

$result =$conn->query("select * from  project");

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $name =$_POST["name"];
    $descrip =$_POST["descrip"];
    $status =$_POST["status"];
    $date =$_POST["date"];
    $edate=$_POST["edate"];

   $sql = $conn->prepare("INSERT INTO project
    (project_name, description, status, start_date, end_date)
    VALUES (?, ?, ?, ?, ?)"
);
    $sql->bind_param("sssss",$name,$descrip,$status,$date,$edate);
    $sql->execute();
    if(empty($name) || empty($descrip) || empty($status) || empty($date) || empty($edate)){
        echo "<script> alert('field is required')</script>";
    }
    else{
        header("Location:dashboard.php");
    }
}

?>


<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
         
        <nav
            class="navbar navbar-expand-sm navbar-light bg-light"
        >
            <div class="container">
                <a class="navbar-brand" href="#">PROJECT-MANAGEMENT</a>
                

                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <h3>Hello, <?= $_SESSION['user'] ?></h3>
                        </li>
                       
                        
                    </ul>
                    
                        <form class="d-flex my-2 my-lg-0" action="./logout.php" method="post">
                        <button class="btn btn-outline-success my-2 my-sm-0" type="submit">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>
        

        </header>
        <main>

        <h3 class="text-center my-4">Project Details</h3>

        <div
            class="container col-4 border rounded shadow p-4 py-3 "
        >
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
                />
               
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Description</label>
                <input
                    type="text"
                    class="form-control"
                    name="descrip"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
                
            </div>
            
           
            <div class="mb-3">
                <label for="" class="form-label">Status</label>
                <select
                    class="form-select form-select-md"
                    name="status"
                    id=""
                >
                    <option selected>Select one</option>
                    <option value="pending">pending</option>
                    <option value="in-progress">in-progress</option>
                    <option value="completed">completed</option>
                </select>
            </div>


            <div class="mb-3">
                <label for="" class="form-label">Start date</label>
                <input
                    type="date"
                    class="form-control"
                    name="date"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
                
            </div>

            <div class="mb-3">
                <label for="" class="form-label">End date</label>
                <input
                    type="date"
                    class="form-control"
                    name="edate"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
                
            </div>

            <div
                class="container text-center"
            >
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Submit
                </button>
                
            </div>
            

            </form>
        </div>
        
        <h3 class="text-center my-4"> dashboard</h3>

        <div
            class="table-responsive"
        >
            <table
                class="table table-primary"
            >
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Project name</th>
                        <th scope="col">Description</th>
                        <th scope="col">Status</th>
                        <th scope="col">Start-date</th>
                        <th scope="col">End-date</th>
                        <th scope="col">Action</th>
                        <th scope="col">Action</th>
                    
                    </tr>
                </thead>
                <tbody>

                <?php while ($row=$result->fetch_assoc()){?>
                            <tr class="">
                                <td ><?=$row["id"] ?></td>
                                <td ><?=$row["project_name"] ?></td>
                                <td ><?=$row["description"] ?></td>
                                <td ><?=$row["status"] ?></td>
                                <td ><?=$row["start_date"] ?></td>
                                <td ><?=$row["end_date"] ?></td>
                                <td ><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="edit.php?id=<?= $row["id"]?>"
                                    role="button"
                                    >Edit</a
                                >
                                </td>
                                <td scope="row"><a
                                    name=""
                                    id=""
                                    class="btn btn-danger"
                                    href="delete.php?id=<?=$row["id"]?>"
                                    role="button"
                                    >Delete</a
                                >
                                </td>
                                
                            </tr>
                            <?php }?>
                    
                </tbody>
            </table>
        </div>
        


        </main>
        <footer>
           
        
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
