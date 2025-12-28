<?php


namespace Google\Service;

use Google\Client;


class ChromeUXReport extends \Google\Service
{


  public $records;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://chromeuxreport.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://chromeuxreport.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'chromeuxreport';

    $this->records = new ChromeUXReport\Resource\Records(
        $this,
        $this->serviceName,
        'records',
        [
          'methods' => [
            'queryHistoryRecord' => [
              'path' => 'v1/records:queryHistoryRecord',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'queryRecord' => [
              'path' => 'v1/records:queryRecord',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(ChromeUXReport::class, 'Google_Service_ChromeUXReport');
