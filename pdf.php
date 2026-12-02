<?php

include 'db.php';
require('vendor/autoload.php');

$result =$conn->query("SELECT * FROM appointment");

$pdf = new TCPDF;
$pdf ->AddPage();
$pdf ->setFont('times','I','14');

$html ='<table border="2" cellpadding="10px">

<tr>
    <td>ID</td>
    <td>Patient_name</td>
    <td>Doctor_name</td>
    <td>Department</td>
    <td>Appointment_date</td>
    <td>Appointment_time</td>
    <td>Status</td>


</tr>';



while ($row = $result->fetch_assoc()) {

    $html .= '<tr>
        <td>' . $row["appointment_id"] . '</td>
        <td>' . $row["patient_name"] . '</td>
        <td>' . $row["doctor_name"] . '</td>
        <td>' . $row["department"] . '</td>
        <td>' . $row["appointment_date"] . '</td>
        <td>' . $row["appointment_time"] . '</td>
        <td>' . $row["status"] . '</td>
    </tr>';

}
$html .='</table>';

$pdf->writeHTML($html,true,false,true,false,'');

$pdf->Output('Appointment.pdf','D');


?>