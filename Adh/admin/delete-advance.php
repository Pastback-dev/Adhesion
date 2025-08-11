<?php
// Include session and database connection
include 'includes/session.php';

if (isset($_GET['id'])) {
    // Get the advance id from the URL
    $id = $_GET['id'];

    // Prepare the DELETE SQL query
    $sql = "DELETE FROM advance WHERE id = '$id'";

    if ($conn->query($sql)) {
        $_SESSION['success'] = 'Advance record deleted successfully';
    } else {
        $_SESSION['error'] = 'Something went wrong. Please try again.';
    }
} else {
    $_SESSION['error'] = 'No advance ID selected.';
}

// Redirect to the advances page
header('Location: advance.php');
exit();
?>
