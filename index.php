<?php
require_once('vendor/autoload.php');

use ExoTransformation\Controller\SessionManager;
use ExoTransformation\Controller\LocationRouter;
use ExoTransformation\Controller\PDOController;
use ExoTransformation\Controller\FormValidator;

$sessionManager = new SessionManager();
$locationRouter = new LocationRouter();
$pdoController = new PDOController('dialogue');
$sessionManager->startSession();
if (!$sessionManager->isUserLoggedIn()) {
  $locationRouter->redirectTo('login.php');
}

$user = $sessionManager->getUserData();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer'])) {
  $pseudo = $user['pseudo'];
  $message = trim($_POST['message']);
  $errors = FormValidator::messageFormValidate($message);
  if (empty($errors)) {
    $pdoController->addMessage($pseudo, $message);
    header("Location: index.php");
    exit();
  }
}

$messages = $pdoController->getMessages();
$nbMessages = count($messages);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

  <!-- Google font -->
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <!-- Playfair display -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
  <!-- Roboto -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">

  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <style>
    * {
      font-family: 'Roboto', sans-serif;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
      font-family: 'Playfair Display', serif;
    }
  </style>

  <title>Dialogue</title>
</head>

<body class="bg-secondary">
  <div class="container bg-light g-0">
    <div class='row '>
      <div class="col-12">
        <h2 class="text-center text-dark fs-1 bg-light p-5 border-bottom"><i class="far fa-comments"></i> Espace de dialogue <i class="far fa-comments"></i></h2>
        <p class="text-center">Welcome back <?= htmlspecialchars($user['pseudo']) ?></p>
        <div class="w-100 d-flex justify-content-center">
          <a href="logout.php" class="btn btn-danger mb-3"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <!-- - 03 - Création d'un formulaire html permettant de poster un message  -->
        <form method="POST" class="mt-5 mx-auto w-50 border p-3 bg-white">
          <hr>
          <div class="mb-3">
            <label for="message" class="form-label">Message <i class="fas fa-feather-alt"></i></label>
            <textarea class="form-control" id="message" name="message"></textarea>
          </div>
          <div class="mb-3">
            <hr>
            <button type="submit" class="btn btn-secondary w-100" id="enregistrer" name="enregistrer"><i class="fas fa-keyboard"></i> Enregistrer <i class="fas fa-keyboard"></i></button>
          </div>
        </form>
      </div>
    </div>
    <div class='row mt-5'>
      <div class="col-12">
        <p class="w-75 mx-auto mb-3">Il y a : <b><?= $nbMessages ?></b> messages</p>
        <!-- - 07 - Affichage des messages avec un peu de mise en forme  -->
        <?php foreach ($messages as $message): ?>
          <div class="card w-75 mx-auto mb-3">
            <div class="card-header bg-dark text-white">
              Par : <?= htmlspecialchars($message["pseudo"]) ?>, le : <?= htmlspecialchars($message["date_fr"]) ?>
            </div>
            <div class="card-body">
              <p class="card-text"><?= htmlspecialchars($message["message"]) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <!-- Option 1: Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
</body>

</html>