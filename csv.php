<?php

use LDAP\Result;

include 'db.php';

header('content-type:text/csv');

header('content-disposition:attachment;filename=emp.csv');

$output = fopen("php://output","w");

fputcsv($output, array('id','name','email','department','designation','salary','joining_date'));

$result=$conn->query("select * from emp_csv");

while($row=$result->fetch_assoc()){

    fputcsv($output,$row);
}

?>