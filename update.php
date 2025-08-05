<?php
$conn = new mysqli("localhost", "root", "", "ajax_2025");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch existing record
    $sql = "SELECT * FROM students WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
    } else {
        echo "Record not found.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}

// Handle update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $address = $_POST['address'];
    $dob     = $_POST['dob'];
    $gender  = $_POST['gender'];
    $subjects = implode(",", $_POST['subjects'] ?? []);
    $state   = $_POST['state'];

    $updateSql = "UPDATE students SET 
                    name='$name', 
                    email='$email', 
                    phone='$phone', 
                    address='$address', 
                    dob='$dob',
                    gender='$gender',
                    subjects='$subjects',
                    state='$state'
                  WHERE id=$id";

    if ($conn->query($updateSql)) {
        echo "<script>alert('Record updated successfully!'); window.location.href='select.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
</head>
<body>
    <h2>Update Student Record</h2>
    <form method="post">
        Name: <input type="text" name="name" value="<?= $row['name'] ?>"><br><br>
        Email: <input type="email" name="email" value="<?= $row['email'] ?>"><br><br>
        Phone: <input type="text" name="phone" value="<?= $row['phone'] ?>"><br><br>
        Address: <input type="text" name="address" value="<?= $row['address'] ?>"><br><br>
        DOB: <input type="date" name="dob" value="<?= $row['dob'] ?>"><br><br>

        Gender:
        <input type="radio" name="gender" value="Male" <?= ($row['gender'] == 'Male') ? 'checked' : '' ?>> Male
        <input type="radio" name="gender" value="Female" <?= ($row['gender'] == 'Female') ? 'checked' : '' ?>> Female<br><br>

        Subjects:<br>
        <input type="checkbox" name="subjects[]" value="PHP" <?= (strpos($row['subjects'], 'PHP') !== false) ? 'checked' : '' ?>> PHP
        <input type="checkbox" name="subjects[]" value="JavaScript" <?= (strpos($row['subjects'], 'JavaScript') !== false) ? 'checked' : '' ?>> JavaScript
        <input type="checkbox" name="subjects[]" value="MySQL" <?= (strpos($row['subjects'], 'MySQL') !== false) ? 'checked' : '' ?>>
        <br>

        State:
        <select name="state">
            <option value="UP" <?= ($row['state'] == 'UP') ? 'selected' : '' ?>>UP</option>
            <option value="MP" <?= ($row['state'] == 'MP') ? 'selected' : '' ?>>MP</option>
            <option value="Delhi" <?= ($row['state'] == 'Delhi') ? 'selected' : '' ?>>Delhi</option>
        </select><br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
