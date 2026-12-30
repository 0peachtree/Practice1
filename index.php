<?php
require 'connect.php';

$stmt = $pdo->prepare('SELECT snackID, snackName, price FROM exam_snacks');
$stmt->execute();
$rows = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Index</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<main>
		<a href='add.php'> Add </a>
		<div class="cards">
			<?php foreach ($rows as $row): ?>
				<div class="card">
					<div class="container">
						<h4><b><?= htmlspecialchars($row['snackName']) ?></b></h4>
						<p><?= htmlspecialchars($row['price']) ?></p>
						<a href="edit.php?snackID=<?= $row['snackID']?>"> Edit </a>
						<a href="delete.php?snackID=<?= $row['snackID']?>"> Delete </a>
					</div>
				</div>
			<?php endforeach ?>
		</div>
	</main>
</body>
</html>
