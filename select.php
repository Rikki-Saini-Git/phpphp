<?php
$conn = new mysqli("localhost", "root", "", "ajax_2025");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM students";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>All Student Records:</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Subjects</th>
                <th>State</th>
                <th>Delete</th>
                <th>Update</th>
            </tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr id='row_" . $row['id'] . "'>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['email']."</td>
                <td>".$row['phone']."</td>
                <td>".$row['address']."</td>
                <td>".$row['dob']."</td>
                <td>".$row['gender']."</td>
                <td>".$row['subjects']."</td>
                <td>".$row['state']."</td>
                <td>
               
                    <button onclick='deleteRecord(".$row['id'].")'> Delete</button>
                </td>
                <td>
                    <a href='update.php?id=".$row['id']."'>Update</a>
                </td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No records found.";
}

$conn->close();
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function deleteRecord(id) {
    if (confirm("Are you sure you want to delete this record?")) {
        $.ajax({
            url: 'delete.php',
            type: 'POST',
            data: { id: id },
            success: function(response) {
                if (response.trim() === "success") {
                    $("#row_" + id).remove(); 
                    alert("Record deleted successfully!");
                } else {
                    alert("Failed to delete: " + response);
                }
            }
        });
    }
}
</script>
