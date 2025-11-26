<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "methodDB";


$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully to MySQL server<br>";


$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
	echo "Database '$dbname' created successfully<br>";
} else {
	echo "Error creating database: " . $conn->error . "<br>";
}

$conn->close();

echo "<hr>";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully to database '$dbname'<br>";

$sql = "DROP TABLE Guest";
$sql = "CREATE TABLE Guests (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
firstname VARCHAR(30) NOT NULL,
lastname VARCHAR(30) NOT NULL,
email VARCHAR(50),
reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
	echo "Table 'Guests' created successfully<br>";
} else {
	echo "Error creating table: " . $conn->error . "<br>";
}

$conn->close();
?>