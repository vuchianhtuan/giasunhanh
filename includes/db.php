<?php
$host = 'fdb1029.awardspace.net'; //localhost
$dbname = '4568469_tutoring'; // tutoring_db
$username = '4568469_tutoring';  // root
$password = 'thinh1939';      // để trống

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
