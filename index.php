<?php
require_once('vendor/autoload.php');

use ExoTransformation\Controller\SessionManager;
use ExoTransformation\Controller\LocationRouter;

$sessionManager = new SessionManager();
$locationRouter = new LocationRouter();
$sessionManager->startSession();
if (!$sessionManager->isUserLoggedIn()) {
  $locationRouter->redirectTo('login.php');
}

$user = $sessionManager->getUserData();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container mt-5 col-md-6 mx-auto">
    <h1>Welcome back <?= htmlspecialchars($user['pseudo']) ?> !</h1>
    <p>Generic home page</p>
    <a href="logout.php" class="btn btn-danger">Logout</a>
  </div>
</body>

</html>