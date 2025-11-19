<?php
//Database connection section
$server = "localhost";
$username = "root";
$password = "";


$CONNECTION = mysqli_connect($server, $username, $password);

if (mysqli_connect_error()) {
	echo "Oops! Database failed to connect to the database server.".mysqli_connect_errno($CONNECTION);
} else {
	echo "Congratulations! Database connected successfully.";
}
?>

<br>

<?php
//Query section

$sql = "CREATE DATABASE orderrecord";

if (mysqli_query($CONNECTION, $sql)) {
	echo "Congratulations! You have successfully created a database.";
} else {
	echo "Maybe there is an error in your query. Please review." .mysqli_error($CONNECTION);
}

mysqli_close($CONNECTION);
?>