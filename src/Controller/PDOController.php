<?php

namespace ExoTransformation\Controller;

use PDO;
use ExoTransformation\Model\User;
use ExoTransformation\Model\Config;

class PDOController
{
  private PDO $pdo;
  private $host = Config::DB_HOST;
  private $user = Config::DB_USER;
  private $pass = Config::DB_PASS;

  public function __construct()
  {
    try {
      $this->pdo = new PDO($this->host, $this->user, $this->pass);
      $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (\PDOException $e) {
      die("Erreur de connexion à la base de données");
    }
  }

  public function registerUser(User $user): bool
  {
    $hashedPassword = password_hash($user->getPassword(), PASSWORD_ARGON2I);
    $stmt = $this->pdo->prepare('INSERT INTO users (pseudo, password, email) VALUES (?, ?, ?)');
    return $stmt->execute([$user->getUsername(), $hashedPassword, $user->getEmail()]);
  }

  public function loginUser(string $email, string $password)
  {
    $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
      return $user;
    }

    return null;
  }

  public function userExists(string $username, string $email): bool
  {
    $stmt = $this->pdo->prepare('SELECT * FROM users WHERE pseudo = ? OR email = ?');
    $stmt->execute([$username, $email]);
    return $stmt->rowCount() > 0;
  }
}
