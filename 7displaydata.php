<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "orderrecord";

$CONNECTION = mysqli_connect($server, $username, $password, $database);

// if (mysqli_connect_error()) {
// 	echo "Oops! Database failed to connect to the database server." .mysqli_connect_errno($CONNECTION);
// } else {
// 	echo "Congratulations! Database connected successfully.";
// }
?>

<table border="2">
	<thead>
		<th>Order ID</th>
		<th>Order Name</th>
		<!-- <th>Unit Price</th> -->
		<th>Order Price</th>
	</thead>
	<tbody>
<?php
	$sql = "SELECT * FROM myorders ORDER BY order_id ASC";
	// $sql="SELECT item,price FROM item ORDER BY price DESC";
	// $sql="SELECT item,price FROM item ORDER BY price ASC";
	// $sql="SELECT DISTINCT item FROM item";

	$result=mysqli_query($CONNECTION, $sql);
	
	if(mysqli_num_rows($result) > 0) {
		$id = 1;
		while ($row=mysqli_fetch_assoc($result)) {
			$name = $row['order_name'];
			$price = $row['order_price'];
			$pprice = number_format($price, 2);
?>
	<tr>
	 <!-- <td><?php echo $row ['order_name']; ?></td> -->
		<td><?php echo $id++; ?></td>
		<td><?php echo $name; ?></td>
		<!-- <td><?php echo $price; ?></td> -->
		<td><?php echo $pprice; ?></td>
	</tr>
<?php
	}
} else { ?>
	<tr>
	<td colspan="4">Empty Results</td>
</tr>
<?php
}
?>
	</tbody>
</table>


