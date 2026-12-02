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
        crossorigin="anonymous" />
</head>

<body>
    <header>
        <nav
            class="navbar navbar-expand-sm navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#">Navbar</a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" aria-current="page">Home
                                <span class="visually-hidden">(current)</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a
                                class="nav-link dropdown-toggle"
                                href="#"
                                id="dropdownId"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">Dropdown</a>
                            <div
                                class="dropdown-menu"
                                aria-labelledby="dropdownId">
                                <a class="dropdown-item" href="#">Action 1</a>
                                <a class="dropdown-item" href="#">Action 2</a>
                            </div>
                        </li>
                    </ul>
                            <form class="d-flex my-2 my-lg-0" action="csv.php" method="post">
                             <button
                            class="btn btn-outline-success my-2 my-sm-0"
                            type="submit">
                            Export To Excel
                        </button>
                            </form>
                            
                    </form>
                </div>
            </div>
        </nav>

    </header>
    <main>
        <h3 class="text-center m-3">Employee Details</h3>

        <div
            class="container col-5 my-3 p-4 shadow rounded border" >


            <form action="" method="post">

                <div class="mb-3">
                    <label for="" class="form-label"> Employee Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id=""
                        aria-describedby="helpId"
                        placeholder="" />

                </div>

                <div class="mb-3">
                    <label for="" class="form-label"> Email</label>
                    <input
                        type="text"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="helpId"
                        placeholder="" />

                </div>

                <div class="mb-2">
                    <label class="form-label">Department</label>

                    <select class="form-select" name="depart" required>
                        <option value="" selected disabled>Select Department</option>
                        <option value="Developer">IT</option>
                        <option value="Manager">Manager</option>
                        <option value="Manager">HR</option>
                        
                    </select>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Designation,</label>
                    <input
                        type="text"
                        class="form-control"
                        name="desig"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                

                <div class="mb-3">
                    <label for="" class="form-label">Salary</label>
                    <input
                        type="number"
                        class="form-control"
                        name="salary"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                   
                </div>
                
                <div class="mb-3">
                    <label for="" class="form-label">Joining_date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                  
                </div>
                
                <div class="text-center m-4">

                <button
                    type="submit"
                    class="btn btn-success"
                >
                    Submit
                </button>
                
    
    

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


<?php

include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){


    $name=$_POST['name'];
    $email=$_POST['email'];
    $depart=$_POST['depart'];
    $desig=$_POST['desig'];
    $salary=$_POST['salary'];
    $date=$_POST['date'];

    $sql = $conn->prepare("INSERT INTO emp_csv(id,emp_name ,email,department,designation,salary,joining_date)values(?,?,?,?,?,?)");
    $sql->bind_param("ssssds",$name,$email,$depart,$desig,$salary,$date);

    if($sql->execute()){

        echo"<script>alert('data inserted')</script>";
    }



}

?>