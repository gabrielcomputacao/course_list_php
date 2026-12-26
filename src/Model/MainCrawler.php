<?php

namespace Course\Manage\Model;

use Symfony\Component\DomCrawler\Crawler;

class MainCrawler
{

    public function __construct(
        private Crawler $crawler
    )
    {
        
    }

    public function getList(){
        
        $list = $this->crawler->filter("h3.text-text-general-heading");

        $arrayList = $list->each(function ($value){
            return $value->text();
        });

        return $arrayList;

    }


}
