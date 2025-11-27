<?php
require_once 'vendor/autoload.php';

use ExoTransformation\Controller\PDOController;
use ExoTransformation\Controller\FormValidator;
use ExoTransformation\Model\User;
use ExoTransformation\Controller\LocationRouter;
use ExoTransformation\Controller\SessionManager;

$sessionManager = new SessionManager();
$sessionManager->startSession();

$pdoController = new PDOController('crypto');
$formValidator = new FormValidator;
$locationRouter = new LocationRouter();
$errors = [];
$success = "";

if (!empty($_POST)) {
  $newUser = new User(
    trim($_POST['pseudo']),
    trim($_POST['email']),
    trim($_POST['password']),
    trim($_POST['password_confirm'])
  );
  $errors = $formValidator->registerFormValidate($newUser, $pdoController);
  if (empty($errors)) {
    if ($pdoController->registerUser($newUser)) {
      $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
      $sessionManager->addSessionData('newly_registered_email', $newUser->getEmail());
      $locationRouter->redirectTo('login.php');
    }
  }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container mt-5">
    <div class="row">
      <div class="col-md-6 mx-auto">
        <h1>Inscription</h1>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if ($success): ?>
          <div class="alert alert-success">
            <?= $success ?>
          </div>
        <?php endif; ?>

        <form action="" method="post">
          <div class="mb-3">
            <label for="pseudo" class="form-label">Pseudo</label>
            <input type="text" class="form-control" id="pseudo" name="pseudo">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="text" class="form-control" id="email" name="email">
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="text" class="form-control" id="password" name="password">
          </div>
          <div class="mb-3">
            <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
            <input type="text" class="form-control" id="password_confirm" name="password_confirm">
          </div>
          <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
          <a href="login.php" class="d-inline-block w-100 text-center">Vous avez deja un compte ? </a>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>