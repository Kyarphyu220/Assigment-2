<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student Record</h1>
    <?php
    $servername = "localhost";
    $username = "root"; 
    $password = "";
    $dbname = "stu_regi_form";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $student_id = "";
    $name = "";
    $mobile = "";
    $email = "";
    $gender = "";
    $departments = [];
    $address = "";

    if (isset($_GET['id'])) {
        $student_id = $_GET['id'];
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $name = $row['name'];
            $mobile = $row['mobile'];
            $email = $row['email'];
            $gender = $row['gender'];
            $departments = explode(", ", $row['departments']);
            $address = $row['address'];
        } else {
            echo "Student not found.";
            exit();
        }
        $stmt->close();
    }


    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
        $student_id = $_POST['id'];
        $name = $_POST['name'];
        $mobile = $_POST['mobile'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];
        $departments = implode(", ", $_POST['department']);
        $address = $_POST['address'];

        $sql = "UPDATE students SET name = ?, mobile = ?, email = ?, gender = ?, departments = ?, address = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $name, $mobile, $email, $gender, $departments, $address, $student_id);

        if ($stmt->execute()) {
            echo "Student record updated successfully!";
            header("Location: view.php"); 
            exit();
        } else {
            echo "Error updating record: " . $stmt->error;
        }
        $stmt->close();
    }

    $conn->close();
    ?>

    <form action="edit.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($student_id); ?>">
        
        <label for="name">Student Name:</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>" required><br><br>

        <label for="mobile">Mobile no.: +95 - </label>
        <input type="text" name="mobile" id="mobile" value="<?php echo htmlspecialchars($mobile); ?>" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>

        <label>Gender:</label>
        <input type="radio" name="gender" value="Male" <?php if($gender == 'Male') echo 'checked'; ?> required> Male
        <input type="radio" name="gender" value="Female" <?php if($gender == 'Female') echo 'checked'; ?>> Female
        <br><br>

        <label>Department:</label><br>
        <input type="checkbox" name="department[]" value="English" <?php if(in_array('English', $departments)) echo 'checked'; ?>> English
        <input type="checkbox" name="department[]" value="Computer" <?php if(in_array('Computer', $departments)) echo 'checked'; ?>> Computer
        <input type="checkbox" name="department[]" value="Business" <?php if(in_array('Business', $departments)) echo 'checked'; ?>> Business
        <br><br>

        <label for="address">Address:</label><br>
        <textarea name="address" id="address" rows="3" cols="30"><?php echo htmlspecialchars($address); ?></textarea>
        <br><br>
        <button type="submit" name="update">Update</button>
         <br><br>
        <a href="view.php">Cancel and Go Back to List</a>
         <br><br>
    </form>
</body>
</html>