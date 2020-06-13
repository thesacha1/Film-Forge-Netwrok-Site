<?php


namespace MatutinoFilms\SystemBundle\Model;


class PasswordModel
{
    public static function generatePassword($secret, $password)
    {
        $salted = $password . '{' . $secret . '}';
        return sha1($salted);
    }
}