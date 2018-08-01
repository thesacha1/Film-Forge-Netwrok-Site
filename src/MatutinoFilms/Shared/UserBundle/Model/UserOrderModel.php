<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 27/07/18
 * Time: 10:06 PM
 */

namespace MatutinoFilms\UserBundle\Model;


class UserOrderModel
{
    const ORDER_FIRST_NAME = 'first-name';
    const ORDER_FIRST_NAME_LABEL = 'First Name';
    const ORDER_LAST_NAME = 'last-name';
    const ORDER_LAST_NAME_LABEL = 'Last Name';
    const ORDER_CREATED = 'created';
    const ORDER_CREATED_LABEL = 'Created';

    public static $values = [
        self::ORDER_FIRST_NAME,
        self::ORDER_LAST_NAME,
        self::ORDER_CREATED
    ];

    public static $choices = [
        self::ORDER_FIRST_NAME_LABEL => self::ORDER_FIRST_NAME,
        self::ORDER_LAST_NAME_LABEL => self::ORDER_LAST_NAME,
        self::ORDER_CREATED_LABEL => self::ORDER_CREATED,
    ];


}