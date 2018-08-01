<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 27/11/17
 * Time: 11:59 PM
 */

namespace MatutinoFilms\SystemBundle\Api;


class Api
{
    const PROTOCOL_HTTP = 'http';
    const PROTOCOL_HTTPS = 'https';

    const RESPONSE_FORMAT_JSON = 'json';
    const RESPONSE_FORMAT_XML = 'xml';

    protected $auth = null;
    protected $endPoint = null;
    protected $options = [];

    protected $success = false;
    protected $error = null;
    protected $data = null;
    protected $protocol = self::PROTOCOL_HTTP;
    protected $responseFormat = self::RESPONSE_FORMAT_JSON;

    protected $params = [];

    /**
     * @param array $auth
     * @param array $options
     * @param array $params
     */
    public function _construct($auth = [], $options = [], $params = [])
    {
        $this->auth = $auth;
        $this->options = $options;
        $this->params = $params;

        if (count($this->options) > 0) {
            $this->defineOptions();
        }
    }

    private function defineOptions()
    {
        if (array_key_exists('response_format', $this->options)) {
            $this->responseFormat = $this->options['response_format'];
        }

        if (array_key_exists('protocol', $this->options)) {
            $this->protocol = $this->options['protocol'];
        }
    }


    /**
     * @return bool
     */
    public function isSuccess()
    {
        return $this->success;
    }

    /**
     * @return null
     *
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * @return null
     */
    public function getData()
    {
        return $this->data;
    }

     /**
     * @return mixed
     * @throws \Exception
     */
    protected function execute()
    {
        if (null == $this->endPoint) {
            throw new \Exception('No API end point defined');
        }

        return $this->doRequest();
    }

    /**
     * @return mixed
     */
    private function doRequest()
    {
        var_dump($this->endPoint);exit;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->endPoint);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-type: application/json')); // Assuming you're requesting JSON
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $response = curl_exec($ch);

        $data = json_decode($response);

        if (null === $data) {
            return false;
        }

        $this->data = $data;

        return $data;
    }
}