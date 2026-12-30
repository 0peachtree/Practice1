<?php
require 'connect.php';

$snackID = filter_var($_GET['snackID'] ?? '', FILTER_VALIDATE_INT);

if ($snackID === false || $snackID <= 0) {
	header('Location: index.php');
	exit;
}

$stmt = $pdo->prepare(
	'SELECT snackID, snackName, price
	FROM exam_snacks
	WHERE snackID = :snackID'
);
$stmt->execute(['snackID' => $snackID]);
$record = $stmt->fetch();

if (!$record) {
	exit('Record not found.');
}

$error = [];
$snackName = $record['snackName'];
$price = $record['price'];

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
		$stmt = $pdo->prepare('UPDATE exam_snacks
			SET snackName = :snackName,
			price = :price
			WHERE snackID = :snackID ');

	// normal

	// $stmt->execute([
	// 	'snackName' => $snackName,
	// 	'price' => $price,
	// 	'snackID' => $snackID
	// ]);


	//bindValue
		$stmt->bindValue(':snackName', $snackName, PDO::PARAM_STR);
		$stmt->bindValue(':price', $price);
		$stmt->bindValue(':snackID', (int) $snackID, PDO::PARAM_INT);

		$stmt->execute();

		header('Location: index.php');
		exit();
	}
	else{
		$error[] = 'The snack could not be updated. Please try again.';
	}
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit</title>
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

		<h1>Edit</h1>
		<form method="post">
			<label for="snackName">Snack Name:</label><br>
			<input type="text" id="snackName" name="<?= htmlspecialchars('snackName') ?>"><br>
			<label for="price">price:</label><br>
			<input type="number" step="0.01" id="price" name="<?= htmlspecialchars('price') ?>">
			<input type="submit" value="Update">
		</form>
	</main>
</body>
</html>