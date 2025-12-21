<?php


namespace Google\Service;

use Google\Client;


class PagespeedInsights extends \Google\Service
{
  
  const OPENID =
      "openid";

  public $pagespeedapi;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://pagespeedonline.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://pagespeedonline.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v5';
    $this->serviceName = 'pagespeedonline';

    $this->pagespeedapi = new PagespeedInsights\Resource\Pagespeedapi(
        $this,
        $this->serviceName,
        'pagespeedapi',
        [
          'methods' => [
            'runpagespeed' => [
              'path' => 'pagespeedonline/v5/runPagespeed',
              'httpMethod' => 'GET',
              'parameters' => [
                'url' => [
                  'location' => 'query',
                  'type' => 'string',
                  'required' => true,
                ],
                'captchaToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'category' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'locale' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'strategy' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'utm_campaign' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'utm_source' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(PagespeedInsights::class, 'Google_Service_PagespeedInsights');
