<?php

include 'db.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $sql = $conn->prepare("DELETE FROM project WHERE id = ?");

    $sql->bind_param("i", $id);

    if ($sql->execute()) {

        echo"<script>
        alert ('Deleted data successfully');
        window.location.href='dashboard.php';
        </script>";
    } else {

        echo "Error deleting product: " ;

    }
}
?>

