<?php
require_once('vendor/autoload.php');

use ExoTransformation\Controller\PDOController;
use ExoTransformation\Controller\FormValidator;
use ExoTransformation\Controller\SessionManager;
use ExoTransformation\Controller\LocationRouter;


$sessionManager = new SessionManager();
$locationRouter = new LocationRouter();
$sessionManager->startSession();
$pdoController = new PDOController('crypto');
$formValidator = new FormValidator();
$errors = [];
$registrationEmail = $sessionManager->getSessionData('newly_registered_email');

if (!empty($_POST)) {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  $errors = $formValidator->loginFormValidate($email, $password);
  if (empty($errors)) {
    $user = $pdoController->loginUser($email, $password);
    if (isset($user)) {
      $sessionManager->setUserData($user);
      $locationRouter->redirectTo('index.php');
    } else {
      $errors[] = "Échec de la connexion. Vérifiez vos identifiants.";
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
  <div class="container mt-5 col-md-6 mx-auto">
    <?php if ($registrationEmail !== null): ?>
      <div class="alert alert-success">
        Inscription réussie ! Vous pouvez maintenant vous connecter.
      </div>
    <?php endif; ?>
    <h1>Connexion</h1>
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?= $error ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <form method="POST" class="d-flex flex-column gap-2">
      <label for="email">Email :</label>
      <input name="email" id="email" type="text" class="form-control" value="<?= isset($registrationEmail) ? htmlspecialchars($registrationEmail) : '' ?>">
      <label for="password">Password :</label>
      <input type="password" name="password" id="password" class="form-control">
      <button type="submit" class="btn btn-primary">Se connecter</button>
      <a href="register.php" class="w-100 text-center">Cree un compte</a>
    </form>
  </div>
</body>

</html>