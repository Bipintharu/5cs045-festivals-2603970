<?php
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$sql = "INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (:festival_name, :days, :city_id)";
	$stmt = $pdo->prepare($sql);
	// Bind parameters
	$stmt->bindParam(':festival_name', $festival_name, PDO::PARAM_STR);
	$stmt->bindParam(':days', $days, PDO::PARAM_INT);
	$stmt->bindParam(':city_id', $city_id, PDO::PARAM_INT);

	$festival_name = trim($_POST["festival_name"]);
	$days = trim($_POST["days"]);
	$city_id = trim($_POST["city_id"]);

	$stmt->execute();

	header("location: index.php");
	exit;
}

$sql = "SELECT city_id, city_name FROM exam_cities";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$exam_cities = $stmt->fetchAll();

$sql = "SELECT exam_festivals.festival_id, exam_festivals.festival_name, exam_festivals.days, exam_cities.city_name, exam_festivals.city_id FROM exam_festivals
INNER JOIN exam_cities ON exam_festivals.city_id = exam_cities.city_id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$exam_festivals = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Festivals</title>
  <link rel ="stylesheet" href="style.css">
</head>
<body>
  <h1>Festivals</h1>
  <form action="index.php" method="post">
    <input type="text" name="festival_name" placeholder="festival_name">
    <input type ="number" name="days" placeholder="days">
    <input type="number" name="city_id" placeholder="city_id">
    <input type="submit" value="Add">
  </form>
  


  <table border="1">
		<tr>
			<th>festival_name</th><th>days</th><th>city_name</th>
		</tr>
		<?php foreach ($exam_festivals as $exam_festival) {?>
			<tr>
				
				<td><?php echo htmlspecialchars($exam_festival['festival_name']);?></td>
				<td><?php echo htmlspecialchars($exam_festival['days']);?></td>
				<td><?php echo htmlspecialchars($exam_festival['city_name']);?></td>
				
				</tr>
		<?php }?>
	</table>
</body>
</html>