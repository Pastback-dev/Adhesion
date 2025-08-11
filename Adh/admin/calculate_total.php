<?php
include 'includes/session.php';

if (isset($_POST['month'])) {
    $selected_month = $_POST['month'];

    // Prepare SQL Query
    $stmt = $conn->prepare("SELECT SUM(tot_amount) AS total_amount, SUM(final_salary) AS total_salary FROM facture WHERE month = ?");
    $stmt->bind_param("s", $selected_month);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // Return response as JSON
    echo json_encode([
        'total_amount' => number_format($row['total_amount'] ?? 0, 2),
        'total_salary' => number_format($row['total_salary'] ?? 0, 2)
    ]);
}
?>
