<?php

namespace ExoTransformation\Controller;

class SessionManager
{
  public function startSession()
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
  }

  public function destroySession()
  {
    if (session_status() === PHP_SESSION_ACTIVE) {
      session_destroy();
    }
  }

  public function setUserData($userData)
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    $_SESSION['user'] = $userData;
  }

  public function isUserLoggedIn(): bool
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    return isset($_SESSION['user']);
  }

  public function getUserData()
  {
    if ($this->isUserLoggedIn()) {
      return $_SESSION['user'];
    }
    return null;
  }

  public function addSessionData(string $key, $value)
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    $_SESSION[$key] = $value;
  }
  public function getSessionData(string $key)
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    return $_SESSION[$key] ?? null;
  }
}
