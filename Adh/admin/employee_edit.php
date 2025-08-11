<?php
	include 'includes/session.php';

	if(isset($_POST['edit'])){
		$empid = $_POST['id'];
		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$address = $_POST['address'];
		$birthdate = $_POST['birthdate'];
		$contact = $_POST['contact'];
		$cin=$_POST['Cin'];
		$gender = $_POST['gender'];
		$position = $_POST['position'];
		$schedule = $_POST['schedule'];
		$salary = $_POST['salary'];
		$repos = $_POST['repos']; // Capture the repos input

// Update SQL query to include repos_day
$sql = "UPDATE employees SET firstname = '$firstname', lastname = '$lastname', address = '$address', 
        birthdate = '$birthdate', contact_info = '$contact', gender = '$gender', position_id = '$position', 
        schedule_id = '$schedule', repos_day = '$repos', salary = '$salary', cin_empl = '$cin' 
        WHERE id = '$empid'";

		if($conn->query($sql)){
			$_SESSION['success'] = 'Employee updated successfully';
		}
		else{
			$_SESSION['error'] = $conn->error;
		}

	}
	else{
		$_SESSION['error'] = 'Select employee to edit first';
	}

	header('location: employee.php');
?>
