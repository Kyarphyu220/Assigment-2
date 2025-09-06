<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
</head>
<body>
    <h1>Student Registration Form</h1>
    <form action="process.php" method="post">
       
        <label for="name">Student Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="mobile">Mobile no.: +95 - </label>
        <input type="text" name="mobile" id="mobile" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label>Gender:</label>
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female"> Female
        <br><br>

        <label>Department:</label><br>
        <input type="checkbox" name="department[]" value="English"> English
        <input type="checkbox" name="department[]" value="Computer"> Computer
        <input type="checkbox" name="department[]" value="Business"> Business
        <br><br>

        <label for="address">Address:</label><br>
        <textarea name="address" id="address" rows="3" cols="30"></textarea>
        <br><br>
        <button type="submit" name="register">Register</button>
        <br><br>

     </form>
    <a href="view.php">View All Registered Students</a>
</body>
</html>

