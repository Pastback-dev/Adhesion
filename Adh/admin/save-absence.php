<?php
include 'includes/session.php';

if(isset($_POST['employee_id']) && isset($_POST['absence_date'])){
    $employee_id = $_POST['employee_id'];
    $absence_date = $_POST['absence_date'];

    $sql = "INSERT INTO absence (employee_id, date) VALUES ('$employee_id', '$absence_date')";
    if($conn->query($sql)){
        $_SESSION['success'] = 'Absence recorded successfully';
    } else {
        $_SESSION['error'] = 'Error recording absence';
    }
}

header('location: absence.php');
?>
