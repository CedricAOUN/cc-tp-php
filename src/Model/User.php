<?php

namespace ExoTransformation\Model;

class User
{
  private string $username;
  private string $password;
  private string $email;
  private string $passwordConfirm;

  public function __construct(string $username, string $email, string $password, string $passwordConfirm)
  {
    $this->username = $username;
    $this->password = $password;
    $this->email = $email;
    $this->passwordConfirm = $passwordConfirm;
  }

  public function getUsername(): string
  {
    return $this->username;
  }

  public function getPassword(): string
  {
    return $this->password;
  }

  public function getEmail(): string
  {
    return $this->email;
  }

  public function getPasswordConfirm(): string
  {
    return $this->passwordConfirm;
  }
}
