<?php

namespace ExoTransformation\Controller;

use ExoTransformation\Model\User;

class FormValidator
{
  public function validateEmail(string $email): bool
  {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
  }

  public function validatePassword(string $password): bool
  {
    return strlen($password) >= 8;
  }
  public function validateUsername(string $username): bool
  {
    $length = strlen($username);
    return $length >= 4 && $length <= 20;
  }
  public function passwordsMatch(string $password, string $confirmPassword): bool
  {
    var_dump($password);
    var_dump($confirmPassword);
    return $password === $confirmPassword;
  }
  public function isNotEmpty(array $fields): bool
  {
    foreach ($fields as $field) {
      if (empty($field)) {
        return false;
      }
    }
    return true;
  }

  public function registerFormValidate(User $user, PDOController $pdoController): array
  {
    $errors = [];

    if (!$this->isNotEmpty([$user->getUsername(), $user->getEmail(), $user->getPassword(), $user->getPasswordConfirm()])) {
      $errors[] = "Tous les champs requis.";
    }

    if (!$this->validateEmail($user->getEmail())) {
      $errors[] = "L'email n'est pas valide.";
    }

    if (!$this->validateUsername($user->getUsername())) {
      $errors[] = "Le pseudo doit faire entre 4 et 20 caractères";
    }

    if (!$this->validatePassword($user->getPassword())) {
      $errors[] = "Le mot de passe doit faire au moins 8 caractères.";
    }

    if (!$this->passwordsMatch($user->getPassword(), $user->getPasswordConfirm())) {
      $errors[] = "Les mots de passe ne correspondent pas.";
    }

    if ($pdoController->userExists($user->getUsername(), $user->getEmail())) {
      $errors[] = "Le pseudo ou l'email est déjà utilisé.";
    }

    return $errors;
  }
  public function loginFormValidate(string $email, string $password): array
  {
    $errors = [];

    if (!$this->isNotEmpty([$email, $password])) {
      $errors[] = "Tous les champs requis.";
    }
    if (!$this->validateEmail($email)) {
      $errors[] = "L'email n'est pas valide.";
    }

    return $errors;
  }
  public static function messageFormValidate(string $message): array
  {
    $errors = [];

    if (empty(trim($message))) {
      $errors[] = "Le message ne peut pas être vide.";
    }
    if (strlen($message) > 500) {
      $errors[] = "Le message ne peut pas dépasser 500 caractères.";
    }

    return $errors;
  }
}

/* 
    $pseudo = trim($_POST['pseudo']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $passwordConfirm = trim($_POST['password_confirm']);

    // Contrôles de validation
    if (empty($pseudo) || empty($email) || empty($password) || empty($passwordConfirm)) {
        $errors[] = "Tous les champs requis.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide.";
    }

    if (iconv_strlen($pseudo) < 4 || iconv_strlen($pseudo) > 20) {
        $errors[] = "Le pseudo doit faire entre 4 et 20 caractères";
    }

    if (iconv_strlen($password) < 6) {
        $errors[] = "Le mot de passe doit faire au moins 6 caractères.";
    }

    if ($password !== $passwordConfirm) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    // Vérifier si l'utilisateur existe déjà
    $userQuery = $pdo->prepare("SELECT * FROM users WHERE pseudo = ?");
    $userQuery->execute([$pseudo]);
    if ($userQuery->rowCount() > 0) {
        $errors[] = "Le pseudo est déjà pris.";
    }
    $emailQuery = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $emailQuery->execute([$email]);
    if ($emailQuery->rowCount() > 0) {
        $errors[] = "L'email est déjà utilisé.";
    }

    // Si pas d'erreurs, on enregistre l'utilisateur
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_ARGON2I);
        $encryptionKey = base64_decode(file_get_contents('keyfile.key'));
        $algo = 'AES-256-CBC';
        $IV = random_bytes(openssl_cipher_iv_length($algo));
        $encyptedEmail = openssl_encrypt($email, $algo, $encryptionKey, OPENSSL_RAW_DATA, $IV);
        $base64EncryptedEmail = base64_encode($IV . $encyptedEmail);
        try {
            $pdo->prepare("INSERT INTO users (pseudo, email, password) VALUES (?, ?, ?)")->execute([$pseudo, $base64EncryptedEmail, $hashedPassword]);
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'insertion en base de données";
        }

        $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";

        header("Location: " . "exo02-login.php");
        exit();
    }

*/