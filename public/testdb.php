<?php
echo "Testing database connection...<br><br>";

$host = 'localhost';
$port = 3307;
$user = 'root';
$pass = '';
$db = 'student_db';

// Try to connect
$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    echo "❌ Connection FAILED!<br>";
    echo "Error: " . mysqli_connect_error() . "<br>";
    echo "<br>Try changing port to 3306:<br>";
    
    // Try port 3306
    $conn2 = mysqli_connect('localhost', 'root', '', 'student_db', 3306);
    if (!$conn2) {
        echo "❌ Port 3306 also failed: " . mysqli_connect_error();
    } else {
        echo "✅ Port 3306 WORKS! Use port 3306 instead.";
        mysqli_close($conn2);
    }
} else {
    echo "✅ Connection SUCCESSFUL on port 3307!<br>";
    
    // Check if table exists
    $result = mysqli_query($conn, "SHOW TABLES LIKE 'students'");
    if (mysqli_num_rows($result) > 0) {
        echo "✅ 'students' table exists!";
    } else {
        echo "❌ 'students' table does NOT exist. Create it!";
    }
    mysqli_close($conn);
}
?>