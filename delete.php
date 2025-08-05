<?php
$conn = new mysqli("localhost", "root", "", "ajax_2025");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Accept only POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "invalid request";
}

$conn->close();
?>
