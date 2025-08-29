<?php
include("config.php");

// If user searched a bus
$bus_id = $_GET['bus_id'] ?? null;
$bus = null;

if ($bus_id) {
    $query = "SELECT b.*, l.latitude, l.longitude, l.tracked_at
              FROM buses b
              LEFT JOIN bus_locations l ON b.bus_code = l.bus_id::varchar
              WHERE b.bus_code = :bus_id
              ORDER BY l.tracked_at DESC LIMIT 1";

    $stmt = $conn->prepare($query);
    $stmt->execute([':bus_id' => $bus_id]);
    $bus = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Track Bus</title>
  <!-- Replace with your actual API key -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDF4cTg7feTZ-UsrXNyCAA8bAGMnZoqOJk"></script>

</head>
<body>
<h2>Bus Tracker</h2>

<form method="get" action="track.php">
    <label>Enter Bus Code:</label>
    <input type="text" name="bus_id" placeholder="MH12-BUS01" required>
    <button type="submit">Track</button>
</form>

<?php if (!empty($bus)) { ?>
    <h3>Details</h3>
   <p><b>Bus Code:</b> <?= htmlspecialchars($bus['bus_code'] ?? '') ?></p>
<p><b>Driver:</b> <?= htmlspecialchars($bus['driver_name'] ?? '') ?></p>
<p><b>Route:</b> <?= htmlspecialchars($bus['route_name'] ?? '') ?></p>
<p><b>From:</b> <?= htmlspecialchars($bus['source'] ?? '') ?> → <?= htmlspecialchars($bus['destination'] ?? '') ?></p>
<p><b>Last Updated:</b> <?= htmlspecialchars($bus['tracked_at'] ?? '') ?></p>

    <p><b>Location:</b> <span id="address">Loading...</span></p>

    <div id="map" style="height:400px;width:100%;border:1px solid #ccc;"></div>
    <script>
      fuvar busPos = {lat: 18.5204, lng: 73.8567}; // Pune coordinates


        var map = new google.maps.Map(document.getElementById('map'), {
          zoom: 14,
          center: busPos
        });

        var marker = new google.maps.Marker({
          position: busPos,
          map: map,
          title: "Bus <?= $bus['bus_code'] ?>"
        });

        // Reverse geocoding to get human-readable address
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({ location: busPos }, (results, status) => {
          if (status === "OK") {
            if (results[0]) {
              document.getElementById("address").innerText = results[0].formatted_address;
            } else {
              document.getElementById("address").innerText = "No address found";
            }
          } else {
            document.getElementById("address").innerText = "Geocoder failed: " + status;
          }
        });
      }
      initMap();
    </script>
<?php } elseif ($bus_id) { ?>
    <p>No data found for bus <?= htmlspecialchars($bus_id) ?>.</p>
<?php } ?>

</body>
</html>

