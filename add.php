<?php
require 'connect.php';
$error = [];
$snackName = '';
$price = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$snackName = trim($_POST['snackName']);
	$price  = trim($_POST['price']);


	if($snackName === ''){
		$error[] = "Please enter snack name";
	}

	if($price === '' || !is_numeric($price) || (float) $price < 0){
		$error[] = "Please enter price";
	}
	
	if (!$error) {
		$stmt = $pdo->prepare('INSERT INTO exam_snacks (snackName, price) VALUES (:snackName, :price)');

	// normal

	// $stmt->execute([
	// 	'snackName' => $snackName,
	// 	'price' => $price
	// ]);


	//bindParam
		$stmt->bindParam(':snackName', $snackName, PDO::PARAM_STR);
		$stmt->bindParam(':price', $price);

		$stmt->execute();

		header('Location: index.php');
		exit();
	}
	else{
		$error[] = 'The snack could not be saved. Please try again.';
	}
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<main>
		<?php if ($error): ?>
			<ul class="errors">
				<?php foreach ($error as $error): ?>
					<li><?= htmlspecialchars($error) ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<h1>Add</h1>
		<form method="post">
			<label for="snackName">Snack Name:</label><br>
			<input type="text" id="snackName" name="snackName"><br>
			<label for="price">price:</label><br>
			<input type="number" step="0.01" id="price" name="price">
			<input type="submit">
		</form>
	</main>
</body>
</html>