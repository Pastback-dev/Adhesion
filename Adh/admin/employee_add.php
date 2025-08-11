<?php
include 'includes/session.php';

if (isset($_POST['add'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $address = $_POST['address'];
    $birthdate = $_POST['birthdate'];
    $contact = $_POST['contact'];
    $cin = $_POST['Cin'];
    $repos = $_POST['repos'];
    $gender = $_POST['gender'];
    $position = $_POST['position'];
    $schedule = $_POST['schedule'];
    $salary = $_POST['salary']; // Capture the salary input
    $filename = $_FILES['photo']['name'];

    // Upload photo if provided
    if (!empty($filename)) {
        move_uploaded_file($_FILES['photo']['tmp_name'], '../images/' . $filename);
    }

    // Creating employee ID
    $letters = '';
    $numbers = '';
    foreach (range('A', 'Z') as $char) {
        $letters .= $char;
    }
    for ($i = 0; $i < 10; $i++) {
        $numbers .= $i;
    }
    $employee_id = substr(str_shuffle($letters), 0, 3) . substr(str_shuffle($numbers), 0, 9);

    // Prepare SQL query
    $sql = "INSERT INTO employees 
                (employee_id, firstname, lastname, address, birthdate, contact_info, gender, position_id, schedule_id, photo, salary, created_on, cin_empl, repos_day) 
            VALUES 
                ('$employee_id', '$firstname', '$lastname', '$address', '$birthdate', '$contact', '$gender', '$position', '$schedule', '$filename', '$salary', NOW(), '$cin', '$repos')";

    // Execute the query and check for errors
    if ($conn->query($sql)) {
        $_SESSION['success'] = 'Employee added successfully';
    } else {
        $_SESSION['error'] = $conn->error;
    }
} else {
    $_SESSION['error'] = 'Fill up add form first';
}

header('location: employee.php');
?>
