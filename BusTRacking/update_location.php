<?php
include("config.php");

if (isset($_POST['bus_id'], $_POST['latitude'], $_POST['longitude'], $_POST['device_id'])) {
    $bus_id   = $_POST['bus_id'];
    $lat      = $_POST['latitude'];
    $lon      = $_POST['longitude'];
    $deviceId = $_POST['device_id'];

    // (Optional) validate that this device is registered for this bus
    $check = $conn->prepare("SELECT * FROM buses WHERE bus_code=:bus_id AND device_id=:device_id");
    $check->execute([':bus_id' => $bus_id, ':device_id' => $deviceId]);

    if ($check->rowCount() === 0) {
        die("Unauthorized device for this bus!");
    }

    // Save location
    $query = "INSERT INTO bus_locations (bus_id, latitude, longitude, device_id) 
              VALUES (:bus_id, :lat, :lon, :device_id)";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':bus_id'   => $bus_id,
        ':lat'      => $lat,
        ':lon'      => $lon,
        ':device_id'=> $deviceId
    ]);
    echo "Location saved!";
} else {
    echo "Missing parameters";
}
?>

