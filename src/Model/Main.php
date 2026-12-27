<?php

namespace Course\Manage\Model;

use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;

class Main{

    public function __construct(
        private Client $cliente,
    )
    {
    }


    public function execute(string $method, string $path)
    {
        $result = $this->cliente->request($method,$path);
        $html = (string) $result->getBody();


        $crawler = new Crawler($html);
        
        $list = $crawler->filter('h3.text-text-general-heading');

        $arrayList = $list->each(function ($value){
            return $value->text();
        });


        for ($i=0; $i < 10 ; $i++) { 
           echo $arrayList[$i] . PHP_EOL;
        }

    }

}