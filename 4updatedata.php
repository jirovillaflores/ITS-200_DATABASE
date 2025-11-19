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

$sql = "UPDATE myorders SET order_name='Pechu Small',order_price='99' WHERE order_id='1'";

if (mysqli_query($CONNECTION, $sql)) {
	echo "Congratulations! You have updated data in your table.";
} else {
	echo "Maybe there is an error in your query. Please review." .mysqli_error($CONNECTION);
}

mysqli_close($CONNECTION);
?>