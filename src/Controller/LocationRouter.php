<?php

namespace ExoTransformation\Controller;

class LocationRouter
{
  public function redirectTo(string $location)
  {
    header("Location: $location");
    exit();
  }
}
