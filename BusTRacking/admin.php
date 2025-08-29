<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Admin Panel</h2>
<a href="add_bus.php" class="btn btn-success mb-3">Add New Bus</a>

<h4>Update Bus Location</h4>
<form method="POST">
    <select name="bus_id" class="form-select mb-2">
        <?php
        $res = $conn->query("SELECT * FROM buses");
        while($row = $res->fetch_assoc()){
            echo "<option value='{$row['id']}'>{$row['bus_number']} ({$row['source']} → {$row['destination']})</option>";
        }
        ?>
    </select>
    <input type="text" name="latitude" placeholder="Latitude" class="form-control mb-2" required>
    <input type="text" name="longitude" placeholder="Longitude" class="form-control mb-2" required>
    <button type="submit" name="update" class="btn btn-primary">Update Location</button>
</form>

<?php
if(isset($_POST['update'])){
    $bus_id = $_POST['bus_id'];
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];
    $conn->query("INSERT INTO locations(bus_id, latitude, longitude) VALUES($bus_id, '$lat', '$lng')");
    echo "<p class='text-success mt-3'>Location Updated!</p>";
}
?>
</body>
</html>
