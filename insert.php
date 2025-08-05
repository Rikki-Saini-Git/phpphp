<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Insert User</title>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name     = $_POST['name'] ?? '';
        $email    = $_POST['email'] ?? ''; 
        $phone    = $_POST['phone'] ?? '';
        $address  = $_POST['address'] ?? '';
        $dob      = $_POST['dob'] ?? '';
        $gender   = $_POST['gender'] ?? '';
$subjects = isset($_POST['subject']) ? implode(', ', $_POST['subject']) : '';
        // $subjects = $_POST['subjects'] ?? '';
        $state    = $_POST['state'] ?? '';

        $conn = new mysqli('localhost', 'root', '', 'ajax_2025');    
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "INSERT INTO students (name, email, phone, address, dob, gender, subjects, state) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssss", $name, $email, $phone, $address, $dob, $gender, $subjects, $state);

        if ($stmt->execute()) {
            echo "<span style='color:green;'>Record inserted successfully!</span>";
        } else {
            echo "<span style='color:red;'>Error: " . $stmt->error . "</span>";
        }

        $stmt->close();
        $conn->close();
    }
    ?>
</body>
</html>