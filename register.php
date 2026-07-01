<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
   <style>
    /* Reset some default styling */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    font-family: Arial, sans-serif;
    background-color: #f3f4f6;
}

/* Container styling */
.registration-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    text-align: center;
}

/* Form header */
.registration-container h2 {
    margin-bottom: 20px;
    font-size: 24px;
    color: #333;
}

/* Form group styling */
.form-group {
    margin-bottom: 15px;
    text-align: left;
}

.form-group label {
    font-size: 14px;
    color: #555;
}

.form-group input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    font-size: 16px;
    border-radius: 4px;
    border: 1px solid #ccc;
    outline: none;
    transition: border-color 0.3s;
}

.form-group input:focus {
    border-color: #4a90e2;
}

/* Button styling */
.register-btn {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    font-weight: bold;
    color: #fff;
    background-color: #4a90e2;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.register-btn:hover {
    background-color: #357abd;
}

/* Link styling */
.registration-container p {
    margin-top: 15px;
    font-size: 14px;
    color: #777;
}

.registration-container a {
    color: #4a90e2;
    text-decoration: none;
}

.registration-container a:hover {
    text-decoration: underline;
}

   </style>
</head>
<body>
    <div class="registration-container">
        <h2>Create an Account</h2>
        <form action="register.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="register-btn">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
</body>
</html>
<?php
$host = 'localhost';
$dbname = 'new';
$username = 'root';  // Use your MySQL username
$password = '';      // Use your MySQL password

// Create a database connection
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check the connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $user = $_POST['username'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    // $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $pass = $_POST['password'];

    // Prepare an SQL statement
    $sql = "INSERT INTO newrecords(name, email,age, password) VALUES ('$user', '$email','$age', '$pass')";

    // Execute the query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Register Successfully....')</script>";
        header("Location: whetherData.php");
        exit;
    } else {
        echo "<script>alert('Registration Failed....')</script>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}
?>


