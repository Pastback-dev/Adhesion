<?php
include 'includes/session.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM conge WHERE conge_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'Leave record deleted successfully.';
    } else {
        $_SESSION['error'] = 'Failed to delete record.';
    }

    $stmt->close();
} else {
    $_SESSION['error'] = 'Select a record to delete.';
}

header('location: conge.php');
