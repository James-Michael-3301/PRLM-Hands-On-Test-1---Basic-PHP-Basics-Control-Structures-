<?php
$user = 'Xenith';
$greet = "Hello";

if (is_string($user)) {

	$greet = "Hello, ".$user;
}

$product = 'Almond Chocolate';
$cost = 10;

for ($i=1; $i <= 15 ; $i++) { 
	
	$subtotal = $cost * $i;

	$discount = ($cost / 100) * ($i%4);

	$totals = [
		$i => $subtotal - $discount
	];
}



?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>James' Shining Store</title>
	<link rel="stylesheet" href="css/styles.css">
</head>
<body>
	<?php require 'includes/header.php'?>
	<h1><?= $greet ?></h1>


	
	<?php foreach ($totals as $quantity => $price) {
		
			if ($quantity == 1) {
				$quantity = $quantity.' pack';
			} else {
				$quantity = $quantity.' packs';
			}
	}

	?>
	
	<table>
		<th>Packs</th>
		<td><?= $quantity ?></td> 
		<th>Price</th>
		<td>$<?= $price ?></td>
	</table>
	<?php require 'includes/footer.php'?>
</body>
</html>

