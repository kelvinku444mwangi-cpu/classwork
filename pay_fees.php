<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "school_fees");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$student_id = intval($_POST['student_id']);
$amount = floatval($_POST['amount']);

$stmt = $conn->prepare("UPDATE students SET amount_paid = amount_paid + ? WHERE id = ?");
$stmt->bind_param("di", $amount, $student_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "<p style='color:green;'>Payment recorded successfully!</p>";
    } else {
        echo "<p style='color:red;'>No student found with ID $student_id.</p>";
    }
} else {
    echo "<p style='color:red;'>Error updating payment: " . $conn->error . "</p>";
}

$stmt->close();
$conn->close();
?>
