<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: weather.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Connect to the database
    $conn = new mysqli('localhost', 'root', '', 'new'); // Database 'new' as per your request

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare the SQL query
    $stmt = $conn->prepare("SELECT id, password FROM newrecords WHERE name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $stored_password);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();

        // Check if the password matches
        if ($password == $stored_password) {
            $_SESSION['username'] = $username;
            $_SESSION['user_id'] = $id;
            header("Location: whetherData.php");
            exit();
        } else {
        }
    } else {
        echo"<script>alert('Invalid User please enter correct information..')</script>";
        // $error = "No user found with that username!";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body{
            background-color:bisque;
        }
        form{
            border: 10px solid grey;
            width: fit-content;
            margin: 10% auto;
            background-color:cyan;
            padding: 50px 100px;
            border-radius: 20px;

        }
        form label{
            color:black;
            font-weight: bold;
            font-size: 1.3rem;
        }
        form input{
            display: block;
            border-radius: 10px;
            padding: 5px 30px;
        }
        button{
            width: 100%;
            padding: 10px 10px;
            background-color:brown;
            border-radius: 10px;
            color: white;
        }
        h3{
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <form method="POST" action="login.php">
        <label for="username">Username:</label>
        <input type="text" name="username" required><br><br>
        
        <label for="password">Password:</label>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Login</button>
        <h3><a href="register.php">Register here...</a></h3>
    </form>

    <?php if (isset($error)) { echo "<p>$error</p>"; } ?>
</body>
</html>
