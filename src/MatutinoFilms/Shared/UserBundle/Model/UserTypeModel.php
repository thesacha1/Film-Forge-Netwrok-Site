<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 27/07/18
 * Time: 11:06 PM
 */

namespace MatutinoFilms\UserBundle\Model;


class UserTypeModel
{
    const TYPE_ACTOR = 'actor';
    const TYPE_WRITER = 'writer';
    const TYPE_PRODUCER = 'producer';
    const TYPE_CO_PRODUCER = 'co-producer';
    const TYPE_EXECUTIVE_PRODUCER = 'executive-producer';
    const TYPE_CO_EXECUTIVE_PRODUCER = 'co-executive-producer';
    const TYPE_DIRECTOR = 'director';
    const TYPE_COLLABORATOR = 'collaborator';

    const TYPE_ACTOR_LABEL = 'Actor';
    const TYPE_WRITER_LABEL = 'Writer';
    const TYPE_PRODUCER_LABEL = 'Producer';
    const TYPE_CO_PRODUCER_LABEL = 'Co-Producer';
    const TYPE_EXECUTIVE_PRODUCER_LABEL = 'Executive Producer';
    const TYPE_CO_EXECUTIVE_PRODUCER_LABEL = 'Co-Executive Producer';
    const TYPE_DIRECTOR_LABEL = 'Director';
    const TYPE_COLLABORATOR_LABEL = 'Collaborator';

    public static $values = [
        self::TYPE_ACTOR,
        self::TYPE_WRITER,
        self::TYPE_PRODUCER,
        self::TYPE_CO_PRODUCER,
        self::TYPE_EXECUTIVE_PRODUCER,
        self::TYPE_CO_EXECUTIVE_PRODUCER,
        self::TYPE_DIRECTOR,
        self::TYPE_COLLABORATOR,
    ];

    public static $choices = [
        self::TYPE_ACTOR_LABEL => self::TYPE_ACTOR,
        self::TYPE_WRITER_LABEL => self::TYPE_WRITER,
        self::TYPE_PRODUCER_LABEL => self::TYPE_PRODUCER,
        self::TYPE_CO_PRODUCER_LABEL => self::TYPE_CO_PRODUCER,
        self::TYPE_EXECUTIVE_PRODUCER_LABEL => self::TYPE_EXECUTIVE_PRODUCER,
        self::TYPE_CO_EXECUTIVE_PRODUCER_LABEL => self::TYPE_CO_EXECUTIVE_PRODUCER,
        self::TYPE_DIRECTOR_LABEL => self::TYPE_DIRECTOR,
        self::TYPE_COLLABORATOR_LABEL => self::TYPE_COLLABORATOR,
    ];
}