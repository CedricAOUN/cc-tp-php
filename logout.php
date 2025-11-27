<?php

require_once('vendor/autoload.php');

use ExoTransformation\Controller\SessionManager;
use ExoTransformation\Controller\LocationRouter;

$sessionManager = new SessionManager();
$locationRouter = new LocationRouter();
$sessionManager->startSession();
$sessionManager->destroySession();
$locationRouter->redirectTo('login.php');
