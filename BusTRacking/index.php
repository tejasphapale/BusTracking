<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bus Tracking System</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2 class="mb-4">Search Buses</h2>
<form method="GET" action="track.php">
    <div class="row">
        <div class="col-md-5">
            <input type="text" name="source" placeholder="Source" class="form-control" required>
        </div>
        <div class="col-md-5">
            <input type="text" name="destination" placeholder="Destination" class="form-control" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
    </div>
</form>

</body>
</html>
