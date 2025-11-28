<?php

require_once 'utils/Validator.php';
require_once 'utils/FileScanner.php';
require_once 'utils/helpers.php';

$users = require 'data/users.php';

use Utils\Validator;
use Utils\FileScanner;

echo "<h2>USER VALIDATION</h2>";
echo "<hr>";

foreach ($users as $user)
{
    echo "<strong>User : " . $user['username'] . "</strong><br>";

    $usernameResult = Validator::validate(
        $user['username'],
        ['Utils\Validator', 'checkUsername']
    );

    $emailResult = Validator::validate(
        $user['email'],
        ['Utils\Validator', 'checkEmail']
    );

    $passwordResult = Validator::validate(
        $user['password'],
        ['Utils\Validator', 'checkPassword']
    );

    showResult("Username", $usernameResult);
    showResult("Email", $emailResult);
    showResult("Password", $passwordResult);

    echo "<hr>";
}

echo "<h2>PROJECT FILE LIST</h2>";
echo "<hr>";

FileScanner::scan(__DIR__);
?>