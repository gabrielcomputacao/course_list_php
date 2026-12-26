<?php

namespace Course\Manage\Model;

use GuzzleHttp\Client;

class HttpGuzzle
{

    public function __construct(
        private Client $client
    )
    {
        
    }


    public function getHtml(string $method,  string $path){

        $result = $this->client->request($method,$path);
        return $result->getBody();

    }


}
