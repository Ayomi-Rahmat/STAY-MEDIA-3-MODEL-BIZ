<?php

require_once(__DIR__ . "/../../bootstrap.php");
date_default_timezone_set("Africa/Lagos");
header('Content-type:application/json');

$input = json_decode(
  file_get_contents('php://input'),
  true
);