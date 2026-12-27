
#! /usr/bin/env php
<?php

require "vendor/autoload.php";

use Course\Manage\Model\HttpGuzzle;
use Course\Manage\Model\Main;
use Course\Manage\Model\MainCrawler;
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;

$clientGuzzle = new Client([
    "base_uri" =>  "https://www.alura.com.br",
]);



$client = new HttpGuzzle($clientGuzzle);

$html = (string) $client->getHtml("GET", "/cursos-online-back-end");
$crawler = new Crawler($html);

$mainCrawler = new MainCrawler($crawler);

$arrayList = $mainCrawler->getList();

/* for ($i = 0; $i < 10; $i++) {
    echo $arrayList[$i] . PHP_EOL;
}
 */
$main = new Main($clientGuzzle);

$main->execute("GET", "/cursos-online-back-end");
