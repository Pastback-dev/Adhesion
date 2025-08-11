<?php
include 'includes/session.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
  $bonus_id = $_GET['id'];

  $sql = "DELETE FROM bonus_payment WHERE bonus_id = '$bonus_id'";
  if ($conn->query($sql)) {
    $_SESSION['success'] = 'Bonus payment deleted successfully';
  } else {
    $_SESSION['error'] = $conn->error;
  }
} else {
  $_SESSION['error'] = 'Select a bonus payment to delete first';
}

header('location: bonus_payment.php');
?>
