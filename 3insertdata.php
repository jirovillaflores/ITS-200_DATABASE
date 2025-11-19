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

$sql = "INSERT INTO myorders (order_id,order_name,order_price) VALUES ('1', 'Pechu Large', '1799'),('2', 'Pechu Family Size', '199')";

if (mysqli_query($CONNECTION, $sql)) {
	echo "Congratulations! You have added multiple data in your table.";
} else {
	echo "Maybe there is an error in your query. Please review." .mysqli_error($CONNECTION);
}

mysqli_close($CONNECTION);
?>