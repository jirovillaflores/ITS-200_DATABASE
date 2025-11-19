<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "orderrecord";

$CONNECTION = mysqli_connect($server, $username, $password, $database);

if (mysqli_connect_error()) {
	echo "Oops! Database failed to connect to the database server.".mysqli_connect_errno($CONNECTION);
} else {
	echo "Congratulations! Database connected successfully.";
}
?>

<br>

<?php

$sql = "CREATE TABLE myorders (order_id int NOT NULL AUTO_INCREMENT, order_name varchar (255), order_price decimal (10,2), PRIMARY KEY (order_id))";

if (mysqli_query($CONNECTION, $sql)) {
	echo "Congratulations! You have created table with attributes.";
} else {
	echo "Maybe there is an error in your query. Please review." .mysqli_error($CONNECTION);
}

mysqli_close($CONNECTION);
?>