<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AJAX Form</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
      
    </style>
</head>
<body>

<form id="myForm">
    <!-- Inputs -->
    <b>Name:</b>
    <input type="text" name="name" placeholder="Name" required><br>
    <b>Email:</b>
    <input type="email" name="email" placeholder="Email" required><br>
    <b>Phone:</b>
    <input type="text" name="phone" placeholder="Phone" required><br>
    <b>Address:</b>
    <input type="text" name="address" placeholder="Address" required><br>
    <b>Date of Birth:</b>
    <input type="date" name="dob" required><br>

    <label>Gender:</label>
    <input type="radio" name="gender" value="Male" required> Male   
    <input type="radio" name="gender" value="Female"> Female<br>

    <label>Subjects:</label><br>
    <input type="checkbox" name="subject[]" value="PHP"> PHP
    <input type="checkbox" name="subject[]" value="JavaScript"> JavaScript
    <input type="checkbox" name="subject[]" value="MySQL"> MySQL<br>
<b>State:</b>
    <input type="text" name="state" placeholder="State" required><br><br>

    <button type="submit">Submit</button>
</form>

<div id="response"></div>

<script>
$(document).ready(function () {
    $('#myForm').on('submit', function (e) {
        e.preventDefault(); 

        $.ajax({
            url: 'insert.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                $('#response').html("<b style='color:green;'>" + response + "</b>");
                $('#myForm')[0].reset();
            },
            error: function () {
                $('#response').html("<b style='color:red;'>AJAX error occurred.</b>");
            }
        });
    });
});
</script>

</body>
</html>