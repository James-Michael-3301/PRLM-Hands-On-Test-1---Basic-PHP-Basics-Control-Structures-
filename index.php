<?php
$user = 'Xenith';
$pagbati = "Hello, ".$user;

$offer = [
	"Almond Chocolates",
	15,
	8,
	6,
];

$reg_price = $offer[1] * $offer[2];

$offer_price = $offer[1] * $offer[3];

$saving = $reg_price - $offer_price;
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

	<h1><?= $pagbati; ?></h1>
	<h1 class="savings">Save $<?= $saving; ?></h1>
	<p>You're buying 15 packs of chocolate for $<?= $offer_price; ?></p>
	<p>While the normal price usually go for $<?= $reg_price; ?></p>
	<em><p>You saved a ton of money just by buying in bulk!</p></em>
	<?php require 'includes/footer.php'?>
</body>
</html>