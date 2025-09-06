<?php
$servername = "localhost";
$username = "root"; 
$password = "";
$dbname = "stu_regi_form";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];


    $departments = implode(", ", $_POST['department']);

    $check_sql = "SELECT id FROM students WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Error: This email address is already registered. Please use a different one.');</script>";
        echo "<script>window.history.back();</script>";
        exit();
    }
    $check_stmt->close();

    $sql = "INSERT INTO students (name, mobile, email, gender, departments, address) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $name, $mobile, $email, $gender, $departments, $address);

    if ($stmt->execute()) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
</head>
<body>
    <h1>Registration Successful</h1>
    <br>
    <a href="index.php">Back to Register</a>
    <br>
    <a href="view.php">View All Registered Students</a>
</body>
</html>
<?php
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>