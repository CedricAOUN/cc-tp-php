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

  public function __construct(?string $dbname = null)
  {
    try {
      if (isset($dbname)) {
        $this->host .= "dbname=$dbname;";
      }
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

  public function getMessages(): array
  {
    $stmt = $this->pdo->query("SELECT id_commentaire, pseudo, message, DATE_FORMAT(date_enregistrement, '%d/%m/%Y à %T') AS date_fr FROM commentaire ORDER BY date_enregistrement DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  public function addMessage(string $pseudo, string $message): bool
  {
    $stmt = $this->pdo->prepare('INSERT INTO commentaire (pseudo, message, date_enregistrement) VALUES (?, ?, NOW())');
    var_dump($stmt);
    return $stmt->execute([$pseudo, $message]);
  }
}
