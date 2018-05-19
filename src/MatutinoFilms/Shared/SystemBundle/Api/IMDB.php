<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 19/11/17
 * Time: 3:27 AM
 */

namespace MatutinoFilms\SystemBundle\Api;

class IMDB extends Api
{
    const API_URL = '//www.theimdbapi.org/api/';

    const TYPE_PERSON = 'person';
    const TYPE_MOVIE = 'movie';

    /**
     * MOVIE - SEARCH = http://www.theimdbapi.org/api/find/movie?title={title}&year={year}
     * MOVIE - ID = http://www.theimdbapi.org/api/movie?movie_id={movie_id}
     * PERSON - SEARCH = http://www.theimdbapi.org/api/find/person?name={person+name}
     * PERSON - ID = http://www.theimdbapi.org/api/person?person_id={person_id}
     */

    public function __construct($auth = [], $options = [], $params = [])
    {
        parent::_construct($auth, $options, $params);
    }

    public function execute()
    {
        $protocol = $this->protocol;
        $type = $this->options['type'];

        $this->endPoint = $protocol . ':' . self::API_URL . $type . '?' . http_build_query($this->params);

        try {
            return parent::execute();
        }
        catch(\Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }
}