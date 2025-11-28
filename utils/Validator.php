<?php
namespace Utils;

class Validator
{
    public static function validate($value, $callback)
    {
        return $callback($value);
    }

    public static function checkUsername($username)
    {
        return strlen($username) >= 3;
    }

    public static function checkEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function checkPassword($password)
    {
        return strlen($password) >= 6;
    }
}
?>