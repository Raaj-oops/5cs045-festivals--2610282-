<?php 
require'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['festival_name'];
    $days = $_POST['days'];
    $city_id = $_POST['city_id'];
    if ($festival_name =0 || $days <=0 || $city_id <= 0) {
        $error = 'Fill in all fields correctly.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (?, ?, ?)");
        $stmt->execute([$name, $days, $city_id]);
        header('Location: index.php');
        exit;
    }
}


$fest = $pdo->query("SELECT festival_name, days , city_name
     FROM exam_festivals JOIN exam_cities ON exam_festivals.city_id= exam_cities.city_id")->fetchALl();


?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Festival</title>
</head>
<body>
	
	<h1> Festivals </h1>
	<form method="post">
		<label> festival name: <input type="text" name="festival_name" ></label>
		<label> Days: <input type="number" name="days"> </label>
		<label> City_id <input type="number" name="city_id"></label>
		<button>Save</button>
	</form>


<br> 
<br> <br>
<br> 
<table border="1">
    <tr><th>Festival_name</th><th>days</th><th>city_name</th>
    <?php foreach ($fest as $s): ?>
    <tr>
        <td><?= htmlspecialchars($s['festival_name']) ?></td>
        <td><?= htmlspecialchars($s['days']) ?></td>
        <td><?= htmlspecialchars($s['city_name']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
