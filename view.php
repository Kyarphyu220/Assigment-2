<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Registered Students</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Registered Students</h1>
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "stu_regi_form";


    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT id, name, mobile, email, gender, departments, address FROM students";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Mobile</th><th>Email</th><th>Gender</th><th>Departments</th><th>Address</th><th>Actions</th></tr>";

        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["name"] . "</td>";
            echo "<td>" . $row["mobile"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["gender"] . "</td>";
            echo "<td>" . $row["departments"] . "</td>";
            echo "<td>" . $row["address"] . "</td>";
            echo "<td><a href='edit.php?id=" . $row["id"] . "'>Edit</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "0 results found.";
    }

    $conn->close();
    ?>

    <a href="index.php">Register a New Student</a>
    <br><br>
</body>
</html>