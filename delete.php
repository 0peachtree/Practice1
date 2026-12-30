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

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!$error) {
		$stmt = $pdo->prepare('DELETE FROM exam_snacks WHERE snackID = :snackID ');
		$stmt->execute(['snackID' => $snackID]);
	}
	else{
		$error = 'This snack could not be deleted.';
	}

}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Delete</title>
</head>
<body>
	<main>
		<?php if ($error): ?>
			<p class="error">
				<?= htmlspecialchars($error) ?>
			</p>
		<?php endif; ?>

		<h2>Delete</h2>

		<p>Are you sure you want to delete <strong><?= htmlspecialchars($record['snackName']) ?></strong>?</p>
		<form method="post">
			<button type="submit">Yes, delete</button>
			<a href="index.php">Cancel</a>
		</form>
	</main>
</body>
</html>