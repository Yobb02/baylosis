<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "alfred"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM baylosis WHERE mobile='$mobile' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        echo "✅ Login successful!";
        header("Location: home.html");
        exit();
    } else {
        echo "❌ Invalid mobile or password";
    }
}

$conn->close();
?>
